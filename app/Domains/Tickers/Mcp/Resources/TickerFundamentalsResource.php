<?php

namespace App\Domains\Tickers\Mcp\Resources;

use App\Domains\Tickers\Models\Ticker;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Contracts\HasUriTemplate;
use Laravel\Mcp\Server\Resource;
use Laravel\Mcp\Support\UriTemplate;

class TickerFundamentalsResource extends Resource implements HasUriTemplate
{
    protected string $description = 'Detailed company fundamentals and profile for a ticker.';

    public function uriTemplate(): UriTemplate
    {
        return new UriTemplate('trading://ticker/{symbol}/fundamentals');
    }

    public function handle(Request $request): Response|ResponseFactory
    {
        $symbol = strtoupper($request->get('symbol'));
        $ticker = Ticker::where('symbol', $symbol)->first();

        if (! $ticker) {
            return Response::error("Ticker {$symbol} not found.");
        }

        // Mapping fundamental data from the model
        // Assuming the Ticker model has these fields enriched via APIs
        return Response::structured([
            'symbol' => $ticker->symbol,
            'name' => $ticker->name,
            'sector' => $ticker->sector,
            'industry' => $ticker->industry,
            'market_cap' => $ticker->market_cap,
            'pe_ratio' => $ticker->pe_ratio,
            'dividend_yield' => $ticker->dividend_yield,
            'beta' => $ticker->beta,
            'employees' => $ticker->employees,
            'ceo' => $ticker->ceo,
            'website' => $ticker->website,
            'headquarters' => $ticker->headquarters,
            'description' => $ticker->description,
        ]);
    }
}
