<?php

use App\Domains\Tickers\Mcp\Resources\TrendingTickersResource;
use App\Domains\Tickers\Models\Ticker;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('trending tickers resource', function () {
    Ticker::factory()->create(['symbol' => 'WIN', 'change_percent' => 10.5, 'is_active' => true]);
    Ticker::factory()->create(['symbol' => 'LOSS', 'change_percent' => -5.2, 'is_active' => true]);

    $response = TypeeServer::resource(TrendingTickersResource::class);

    $response->assertOk();
    $response->assertSee('WIN');
    $response->assertSee('LOSS');
    $response->assertSee('top_gainers');
    $response->assertSee('top_losers');
});
