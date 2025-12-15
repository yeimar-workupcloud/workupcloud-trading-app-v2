<?php

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Mcp\Tools\AddToWatchlistTool;
use App\Domains\Watchlists\Mcp\Tools\CreateWatchlistTool;
use App\Domains\Watchlists\Mcp\Tools\DeleteWatchlistTool;
use App\Domains\Watchlists\Mcp\Tools\RemoveFromWatchlistTool;
use App\Domains\Watchlists\Models\Watchlist;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

uses(RefreshDatabase::class);

test('create and delete watchlist tool', function () {
    $user = User::factory()->create();

    // Create
    $response = TypeeServer::actingAs($user)->tool(CreateWatchlistTool::class, [
        'name' => 'Tech Stocks',
        'description' => 'My tech picks',
    ]);

    $response->assertOk();
    assertDatabaseHas('watchlists', ['name' => 'Tech Stocks', 'user_id' => $user->id]);

    // Delete
    $response = TypeeServer::actingAs($user)->tool(DeleteWatchlistTool::class, [
        'name' => 'Tech Stocks',
        'confirm' => true,
    ]);

    $response->assertOk();
    assertDatabaseMissing('watchlists', ['name' => 'Tech Stocks']);
});

test('manage tickers in watchlist', function () {
    $user = User::factory()->create();
    $watchlist = Watchlist::factory()->create(['user_id' => $user->id, 'name' => 'My List']);
    $ticker = Ticker::factory()->create(['symbol' => 'NVDA']);

    // Add
    $response = TypeeServer::actingAs($user)->tool(AddToWatchlistTool::class, [
        'symbol' => 'NVDA',
        'watchlist_name' => 'My List',
    ]);

    $response->assertOk();
    expect($watchlist->refresh()->tickers->contains($ticker))->toBeTrue();

    // Remove
    $response = TypeeServer::actingAs($user)->tool(RemoveFromWatchlistTool::class, [
        'symbol' => 'NVDA',
        'watchlist_name' => 'My List',
    ]);

    $response->assertOk();
    expect($watchlist->refresh()->tickers->contains($ticker))->toBeFalse();
});
