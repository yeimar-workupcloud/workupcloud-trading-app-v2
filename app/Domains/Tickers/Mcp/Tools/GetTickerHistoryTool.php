<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Actions\GetTickerHistoryAction;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class GetTickerHistoryTool extends Tool
{
    protected string $name = 'get-ticker-history';

    protected string $description = 'Get historical daily price data (OHLCV) for a ticker.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'days' => $schema->integer()->description('Number of past days to fetch (default 30).')->default(30),
        ];
    }

    public function handle(Request $request, GetTickerHistoryAction $action): Response|ResponseFactory
    {
        $symbol = strtoupper($request->string('symbol'));
        $days = $request->integer('days', 30);

        $ticker = Ticker::where('symbol', $symbol)->first();

        if (! $ticker) {
            return Response::error("Ticker {$symbol} not found.");
        }

        $history = $action->execute($ticker, $days);

        return Response::structured($history->map(fn ($item) => [
            'date' => $item->price_date->toDateString(),
            'open' => $item->open,
            'high' => $item->high,
            'low' => $item->low,
            'close' => $item->close,
            'volume' => $item->volume,
        ])->toArray());
    }
}
