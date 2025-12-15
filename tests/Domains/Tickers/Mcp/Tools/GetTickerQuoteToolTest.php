<?php

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Actions\UpdateTickerQuoteAction;
use App\Domains\Tickers\Data\TickerData;
use App\Domains\Tickers\Mcp\Tools\GetTickerQuoteTool;
use App\Domains\Tickers\Models\Ticker;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('handle returns structured response with valid input', function () {
    // Arrange
    $symbol = 'AAPL';
    $user = User::factory()->create();

    $ticker = Ticker::factory()->create(['symbol' => $symbol]);

    // Mock the TickerData that UpdateTickerQuoteAction returns
    $tickerData = TickerData::fromModel($ticker);

    $mockAction = Mockery::mock(UpdateTickerQuoteAction::class);
    $mockAction->shouldReceive('execute')
        ->once()
        ->andReturn($tickerData);

    // Bind the mock to the container
    $this->instance(UpdateTickerQuoteAction::class, $mockAction);

    // Act
    $response = TypeeServer::actingAs($user)
        ->tool(GetTickerQuoteTool::class, ['symbol' => $symbol]);

    // Assert
    $response->assertOk();
    $response->assertSee($symbol);
    $response->assertSee('ticker');
});

test('handle validates input', function () {
    $user = User::factory()->create();

    $response = TypeeServer::actingAs($user)
        ->tool(GetTickerQuoteTool::class, ['symbol' => '']); // Invalid empty symbol

    $response->assertHasErrors();
});
