<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can add ticker to watchlist and includes hateoas links', function (): void {
    $user = User::factory()->create();
    $watchlist = Watchlist::factory()->create(['user_id' => $user->id]);
    $ticker = Ticker::factory()->withSymbol('AAPL')->create();

    // Add ticker to watchlist
    $response = $this->actingAs($user, 'sanctum')
        ->postJson("/api/v1/watchlists/{$watchlist->id}/tickers", [
            'ticker' => $ticker->symbol,
            'notes' => 'Test notes',
        ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'symbol',
                'ticker_id',
                'watchlist_id',
                '_links',
            ],
        ]);

    // Verify HATEOAS structure
    $data = $response->json('data');

    expect($data['object'])->toEqual('watchlist_ticker')
        ->and($data)->toHaveKey('_links');

    // Verify links
    $links = collect($data['_links'])->keyBy('rel');
    expect($links)->toHaveKeys(['self', 'watchlist', 'ticker', 'delete'])
        ->and($links['self']['href'])->toContain("/api/v1/watchlists/{$watchlist->id}/tickers/{$ticker->symbol}")
        ->and($links['watchlist']['href'])->toContain("/api/v1/watchlists/{$watchlist->id}")
        ->and($links['ticker']['href'])->toContain("/api/v1/tickers/{$ticker->id}")
        ->and($links['self']['method'])->toEqual('GET')
        ->and($links['delete']['method'])->toEqual('DELETE');
});

test('can list tickers in a watchlist', function () {
    $user = User::factory()->create();
    $watchlist = Watchlist::factory()->create(['user_id' => $user->id]);
    $ticker = Ticker::factory()->create(['symbol' => 'AAPL']);

    // Add ticker via API to ensure proper creation
    $this->actingAs($user, 'sanctum')
        ->postJson("/api/v1/watchlists/{$watchlist->id}/tickers", [
            'ticker' => $ticker->symbol,
        ]);

    $response = $this->actingAs($user, 'sanctum')
        ->getJson("/api/v1/watchlists/{$watchlist->id}/tickers");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'symbol',
                ],
            ],
            'meta' => [
                'current_page',
                'from',
                'last_page',
            ],
        ]);
});
