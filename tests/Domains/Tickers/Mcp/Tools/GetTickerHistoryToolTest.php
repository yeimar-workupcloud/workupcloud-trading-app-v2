<?php

use App\Domains\Tickers\Actions\GetTickerHistoryAction;
use App\Domains\Tickers\Mcp\Tools\GetTickerHistoryTool;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Tickers\Models\TickerPrice;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('get ticker history tool', function () {
    $ticker = Ticker::factory()->create(['symbol' => 'AAPL']);

    $price = new TickerPrice([
        'close' => 150.00,
        'open' => 148.00,
        'high' => 152.00,
        'low' => 147.00,
        'volume' => 1000000,
        'price_date' => now(),
    ]);
    $history = new \Illuminate\Database\Eloquent\Collection([$price]);

    $mockAction = Mockery::mock(GetTickerHistoryAction::class);
    $mockAction->shouldReceive('execute')
        ->once()
        ->with(Mockery::on(fn ($arg) => $arg->id === $ticker->id), 30)
        ->andReturn($history);

    $this->instance(GetTickerHistoryAction::class, $mockAction);

    $response = TypeeServer::tool(GetTickerHistoryTool::class, [
        'symbol' => 'AAPL',
        'days' => 30,
    ]);

    $response->assertOk();
    $response->assertSee('150');
    $response->assertSee(now()->toDateString());
});
