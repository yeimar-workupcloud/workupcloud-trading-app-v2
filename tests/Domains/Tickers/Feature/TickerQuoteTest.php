<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->ticker = Ticker::factory()->withSymbol('AAPL')->create();
});

test('can get quote for a ticker', function (): void {
    Http::fake([
        '*' => Http::response([
            'Global Quote' => [
                '05. price' => '150.50',
                '09. change' => '2.50',
                '10. change percent' => '1.69%',
            ],
        ], 200),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/{$this->ticker->symbol}/quote");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'symbol',
                'current_price',
                'change_percent',
            ],
        ]);
});

test('requires authentication to get quote', function (): void {
    $response = $this->getJson("/api/v1/tickers/{$this->ticker->symbol}/quote");

    $response->assertUnauthorized()
        ->assertJson([
            'error' => [
                'status' => 401,
                'code' => 'UNAUTHENTICATED',
                'title' => 'Authentication is required.',
            ],
        ]);
});

test('returns 404 when ticker does not exist for quote', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/INVALIDTICKER/quote');

    $response->assertNotFound();
});
