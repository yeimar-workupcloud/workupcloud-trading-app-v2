<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Docs;

use App\Domains\Watchlists\Actions\AddTickerToWatchlistAction;
use App\Domains\Watchlists\Actions\RemoveTickerFromWatchlistAction;
use App\Domains\Watchlists\Http\Requests\AddTickerToWatchlistRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el WatchlistTickerController.
 */
trait WatchlistTickerControllerDoc
{
    /**
     * Documentación del endpoint GET /api/v1/watchlists/{id}/tickers
     */
    #[OA\Get(
        path: '/api/v1/watchlists/{id}/tickers',
        summary: 'List tickers in watchlist',
        description: 'Retrieve a list of tickers in a specific watchlist',
        operationId: 'listWatchlistTickers',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Watchlist UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Watchlist tickers retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'OK'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/WatchlistTickerResource')
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Watchlist not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function index(string $watchlistId, \App\Domains\Watchlists\Actions\ListWatchlistTickersAction $action): JsonResponse;

    /**
     * Documentación del endpoint GET /api/v1/watchlists/{id}/tickers/{symbol}
     */
    #[OA\Get(
        path: '/api/v1/watchlists/{id}/tickers/{symbol}',
        summary: 'Get specific ticker in watchlist',
        description: 'Retrieve details of a specific ticker in a watchlist',
        operationId: 'getWatchlistTicker',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Watchlist UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'symbol',
                in: 'path',
                description: 'Ticker symbol',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'AAPL')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Watchlist ticker details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'OK'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/WatchlistTickerResource'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Watchlist or ticker not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function show(string $watchlistId, string $ticker): JsonResponse;

    /**
     * Documentación del endpoint POST /api/v1/watchlists/{id}/tickers
     */
    #[OA\Post(
        path: '/api/v1/watchlists/{id}/tickers',
        summary: 'Add ticker to watchlist',
        description: 'Add a ticker symbol to a watchlist',
        operationId: 'addTickerToWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Watchlist UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Ticker to add',
            content: new OA\JsonContent(
                required: ['ticker'],
                properties: [
                    new OA\Property(
                        property: 'ticker',
                        type: 'string',
                        example: 'AAPL',
                        description: 'Ticker symbol to add',
                        maxLength: 10
                    ),
                    new OA\Property(
                        property: 'target_price',
                        type: 'number',
                        format: 'float',
                        example: 150.00,
                        description: 'Target price for alerts'
                    ),
                    new OA\Property(
                        property: 'notes',
                        type: 'string',
                        example: 'Buy on dip',
                        description: 'Optional notes'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Ticker added to watchlist successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Ticker added to watchlist successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/AddTickerToWatchlistResultData'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Watchlist not found'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function store(AddTickerToWatchlistRequest $request, string $watchlistId, AddTickerToWatchlistAction $action): JsonResponse;

    /**
     * Documentación del endpoint DELETE /api/v1/watchlists/{id}/tickers/{symbol}
     */
    #[OA\Delete(
        path: '/api/v1/watchlists/{id}/tickers/{symbol}',
        summary: 'Remove ticker from watchlist',
        description: 'Remove a ticker symbol from a watchlist',
        operationId: 'removeTickerFromWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Watchlist UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'symbol',
                in: 'path',
                description: 'Ticker symbol to remove',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'AAPL')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Ticker removed from watchlist successfully',
            ),
            new OA\Response(response: 404, description: 'Watchlist or ticker not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function destroy(string $watchlistId, string $ticker, RemoveTickerFromWatchlistAction $action): JsonResponse;
}
