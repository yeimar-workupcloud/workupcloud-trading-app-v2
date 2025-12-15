<?php

namespace App\Domains\Insights\Mcp\Tools;

use App\Domains\Insights\Actions\GenerateInsightAction;
use App\Domains\Insights\Data\StoreInsightData;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class GenerateInsightTool extends Tool
{
    protected string $name = 'generate-insight';

    protected string $description = 'Generate a new AI insight for a specific ticker.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The ticker symbol to analyze.')->required(),
            'type' => $schema->string()->description('Type of insight (e.g. technical, fundamental, sentiment).')->default('general'),
        ];
    }

    public function handle(Request $request, GenerateInsightAction $action): Response|ResponseFactory
    {
        $symbol = strtoupper($request->string('symbol'));
        $ticker = Ticker::where('symbol', $symbol)->first();

        if (! $ticker) {
            return Response::error("Ticker {$symbol} not found.");
        }

        $data = new StoreInsightData(
            symbol: $symbol,
        );

        try {
            $insightData = $action->execute($data);

            if (! $insightData) {
                return Response::error('Failed to generate insight (no data returned).');
            }

            return Response::structured([
                'status' => 'success',
                'insight_id' => $insightData->id,
                'title' => $insightData->title,
                'summary' => $insightData->body, // ResultInsightData maps body from model
            ]);
        } catch (\Exception $e) {
            return Response::error('Failed to generate insight: ' . $e->getMessage());
        }
    }
}
