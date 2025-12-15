<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Actions\ListTickersAction;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Http\Request as HttpRequest;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class ListTickersTool extends Tool
{
    protected string $name = 'list-tickers';

    protected string $description = 'List all tickers with pagination, sorting, and filtering options.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'search' => $schema->string()->description('Search by symbol or name (partial match).'),
            'is_active' => $schema->boolean()->description('Filter by active status.'),
            'sort' => $schema->string()->enum(['symbol', '-symbol', 'name', '-name', 'created_at', '-created_at'])->description('Sort field (prefix with - for descending).'),
            'page' => $schema->integer()->description('Page number (default 1).')->default(1),
            'per_page' => $schema->integer()->description('Items per page (default 15).')->default(15),
        ];
    }

    public function handle(Request $request, ListTickersAction $action): Response|ResponseFactory
    {
        // Construct an Illuminate Request to pass to the Action (which uses Spatie QueryBuilder)
        $queryParams = [
            'page' => $request->integer('page', 1),
            'per_page' => $request->integer('per_page', 15),
        ];

        if ($request->has('search')) {
            $queryParams['filter']['quickSearch'] = $request->string('search');
        }

        if ($request->has('is_active')) {
            $queryParams['filter']['is_active'] = $request->boolean('is_active') ? '1' : '0';
        }

        if ($request->has('sort')) {
            $queryParams['sort'] = $request->string('sort');
        }

        // Mocking the request for the action
        $httpRequest = new HttpRequest($queryParams);

        $paginator = $action->execute($httpRequest);

        return Response::structured([
            'data' => collect($paginator->items())->map(fn ($t) => [
                'symbol' => $t->symbol,
                'name' => $t->name,
                'is_active' => $t->is_active,
                'market' => $t->market,
                'current_price' => $t->current_price,
            ]),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
            ],
        ]);
    }
}
