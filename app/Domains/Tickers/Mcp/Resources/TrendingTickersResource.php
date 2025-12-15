<?php

namespace App\Domains\Tickers\Mcp\Resources;

use App\Domains\Tickers\Models\Ticker;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Resource;

class TrendingTickersResource extends Resource
{
    protected string $uri = 'trading://market/trending';

    protected string $name = 'trending-tickers';

    protected string $description = 'List of trending tickers based on volume or price change.';

    public function handle(Request $request): Response|ResponseFactory
    {
        // Logic to find trending tickers: e.g., top gainers or high volume today
        $gainers = Ticker::orderByDesc('change_percent')
            ->where('is_active', true)
            ->limit(5)
            ->get();

        $losers = Ticker::orderBy('change_percent')
            ->where('is_active', true)
            ->limit(5)
            ->get();

        return Response::structured([
            'top_gainers' => $gainers->map(fn ($t) => [
                'symbol' => $t->symbol,
                'change_percent' => $t->change_percent,
                'price' => $t->current_price,
            ]),
            'top_losers' => $losers->map(fn ($t) => [
                'symbol' => $t->symbol,
                'change_percent' => $t->change_percent,
                'price' => $t->current_price,
            ]),
        ]);
    }
}
