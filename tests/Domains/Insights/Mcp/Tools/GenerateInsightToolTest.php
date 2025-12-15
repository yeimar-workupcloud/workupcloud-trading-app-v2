<?php

use App\Domains\Insights\Actions\GenerateInsightAction;
use App\Domains\Insights\Data\ResultInsightData;
use App\Domains\Insights\Data\StoreInsightData;
use App\Domains\Insights\Mcp\Tools\GenerateInsightTool;
use App\Domains\Insights\Models\Insight;
use App\Domains\Tickers\Models\Ticker;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('generate insight tool', function () {
    $ticker = Ticker::factory()->create(['symbol' => 'AAPL']);
    // Use 'body' because 'summary' is not in model, but test logic uses factory
    $insight = Insight::factory()->create(['title' => 'Analysis for AAPL', 'body' => 'Bullish']);
    $resultData = ResultInsightData::fromModel($insight);

    $mockAction = Mockery::mock(GenerateInsightAction::class);
    $mockAction->shouldReceive('execute')
        ->once()
        ->with(Mockery::type(StoreInsightData::class))
        ->andReturn($resultData);

    $this->instance(GenerateInsightAction::class, $mockAction);

    $response = TypeeServer::tool(GenerateInsightTool::class, [
        'symbol' => 'AAPL',
        'type' => 'technical',
    ]);

    $response->assertOk();
    $response->assertSee('Analysis for AAPL');
});
