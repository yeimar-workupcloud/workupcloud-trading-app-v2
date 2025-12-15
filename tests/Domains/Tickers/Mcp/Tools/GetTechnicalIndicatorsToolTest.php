<?php

use App\Domains\Tickers\Actions\GetTickerHistoryAction;
use App\Domains\Tickers\Mcp\Tools\GetTechnicalIndicatorsTool;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Tickers\Models\TickerPrice;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('get technical indicators tool', function () {
    $ticker = Ticker::factory()->create(['symbol' => 'AAPL']);

    // Seed 20 prices
    for ($i = 0; $i < 20; $i++) {
        TickerPrice::factory()->create([
            'ticker_id' => $ticker->id,
            'close' => 100 + $i,
            'price_date' => now()->subDays(20 - $i),
        ]);
    }

    $prices = new \Illuminate\Database\Eloquent\Collection;
    for ($i = 0; $i < 20; $i++) {
        $prices->push(new TickerPrice(['close' => 100 + $i, 'price_date' => now()->subDays(20 - $i)]));
    }

    $mockAction = Mockery::mock(GetTickerHistoryAction::class);
    $mockAction->shouldReceive('execute')
        ->once()
        ->andReturn($prices);

    $this->instance(GetTickerHistoryAction::class, $mockAction);

    $response = TypeeServer::tool(GetTechnicalIndicatorsTool::class, [
        'symbol' => 'AAPL',
        'indicators' => 'RSI',
    ]);

    $response->assertOk();
    $response->assertSee('RSI_14');
    $response->assertSee('AAPL');
});
