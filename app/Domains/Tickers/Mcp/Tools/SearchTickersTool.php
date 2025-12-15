<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;
use Spatie\QueryBuilder\QueryBuilder;

class SearchTickersTool extends Tool
{
    protected string $name = 'search-tickers';

    protected string $description = 'Search for stock tickers by symbol or name.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('The search term (symbol or company name).')->required(),
            'limit' => $schema->integer()->description('Max number of results to return (default 10).')->default(10),
        ];
    }

    public function handle(Request $request): Response|ResponseFactory
    {
        $query = $request->string('query');
        $limit = $request->integer('limit', 10);

        $tickers = QueryBuilder::for(Ticker::class)
            ->where(function ($q) use ($query) {
                $q->where('symbol', 'like', "%{$query}%")
                    ->orWhere('name', 'like', "%{$query}%");
            })
            ->limit($limit)
            ->get();

        return Response::structured(['tickers' => $tickers->map(fn ($ticker) => [
            'symbol' => $ticker->symbol,
            'name' => $ticker->name,
            'market' => $ticker->market,
            'current_price' => $ticker->current_price,
            'exchange' => $ticker->exchange,
        ])->toArray()]);
    }
}
