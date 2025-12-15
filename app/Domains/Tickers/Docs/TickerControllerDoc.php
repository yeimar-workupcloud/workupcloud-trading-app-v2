<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Docs;

use App\Domains\Tickers\Actions\CreateTickerAction;
use App\Domains\Tickers\Actions\DeleteTickerAction;
use App\Domains\Tickers\Actions\ListTickersAction;
use App\Domains\Tickers\Actions\UpdateTickerAction;
use App\Domains\Tickers\Http\Requests\IndexTickersRequest;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * Trait that contains the OpenAPI documentation for the TickerController.
 */
trait TickerControllerDoc
{
    /**
     * Documentation for the GET /api/v1/tickers endpoint.
     */
    #[OA\Get(
        path: '/api/v1/tickers',
        summary: 'List tickers',
        description: 'Retrieve a paginated list of ticker symbols with optional filtering',
        operationId: 'listTickers',
        tags: ['Tickers'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Page number for pagination',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, example: 1),
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                description: 'Items per page',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15),
            ),
            new OA\Parameter(
                name: 'search',
                in: 'query',
                description: 'Search term for filtering tickers',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'Apple'),
            ),
            new OA\Parameter(
                name: 'sector',
                in: 'query',
                description: 'Filter by sector',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'Technology'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Tickers list retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Tickers retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/TickerResource'),
                        ),
                        new OA\Property(
                            property: 'meta',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                                new OA\Property(property: 'total', type: 'integer', example: 100),
                                new OA\Property(property: 'last_page', type: 'integer', example: 7),
                            ],
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ],
    )]
    abstract public function index(IndexTickersRequest $request, ListTickersAction $action): JsonResponse;

    /**
     * Documentation for the GET /api/v1/tickers/{ticker} endpoint.
     */
    #[OA\Get(
        path: '/api/v1/tickers/{ticker}',
        summary: 'Get ticker details',
        description: 'Retrieve detailed information for a specific ticker symbol',
        operationId: 'getTicker',
        tags: ['Tickers'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'ticker',
                in: 'path',
                description: 'Ticker identifier',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'AAPL'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ticker details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Ticker retrieved successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/TickerResource'),
                    ],
                ),
            ),
            new OA\Response(response: 404, description: 'Ticker not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ],
    )]
    abstract public function show(Ticker $ticker): JsonResponse;

    /**
     * Documentation for the POST /api/v1/tickers endpoint.
     */
    #[OA\Post(
        path: '/api/v1/tickers',
        summary: 'Create ticker',
        description: 'Add a new ticker symbol to the system',
        operationId: 'createTicker',
        tags: ['Tickers'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Ticker data',
            content: new OA\JsonContent(
                required: ['symbol', 'name'],
                properties: [
                    new OA\Property(
                        property: 'symbol',
                        type: 'string',
                        example: 'AAPL',
                        description: 'Ticker symbol',
                        maxLength: 10,
                    ),
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Apple Inc.',
                        description: 'Company name',
                        maxLength: 255,
                    ),
                    new OA\Property(
                        property: 'sector',
                        type: 'string',
                        example: 'Technology',
                        description: 'Company sector',
                    ),
                    new OA\Property(
                        property: 'industry',
                        type: 'string',
                        example: 'Consumer Electronics',
                        description: 'Company industry',
                    ),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Ticker created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Ticker created successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/TickerResource'),
                    ],
                ),
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ],
    )]
    abstract public function store(\App\Domains\Tickers\Http\Requests\StoreTickerRequest $request, CreateTickerAction $action): JsonResponse;

    /**
     * Documentation for the PUT /api/v1/tickers/{ticker} endpoint.
     */
    #[OA\Put(
        path: '/api/v1/tickers/{ticker}',
        summary: 'Update ticker',
        description: 'Update ticker information',
        operationId: 'updateTicker',
        tags: ['Tickers'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'ticker',
                in: 'path',
                description: 'Ticker identifier',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'AAPL'),
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Updated ticker data',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Apple Inc.',
                        description: 'Company name',
                    ),
                    new OA\Property(
                        property: 'sector',
                        type: 'string',
                        example: 'Technology',
                        description: 'Company sector',
                    ),
                    new OA\Property(
                        property: 'industry',
                        type: 'string',
                        example: 'Consumer Electronics',
                        description: 'Company industry',
                    ),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ticker updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Ticker updated successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/TickerResource'),
                    ],
                ),
            ),
            new OA\Response(response: 404, description: 'Ticker not found'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ],
    )]
    abstract public function update(Ticker $ticker, \App\Domains\Tickers\Http\Requests\UpdateTickerRequest $request, UpdateTickerAction $action): JsonResponse;

    /**
     * Documentation for the DELETE /api/v1/tickers/{ticker} endpoint.
     */
    #[OA\Delete(
        path: '/api/v1/tickers/{ticker}',
        summary: 'Delete ticker',
        description: 'Remove a ticker from the system',
        operationId: 'deleteTicker',
        tags: ['Tickers'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'ticker',
                in: 'path',
                description: 'Ticker identifier',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'AAPL'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Ticker deleted successfully',
            ),
            new OA\Response(response: 404, description: 'Ticker not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ],
    )]
    abstract public function destroy(Ticker $ticker, DeleteTickerAction $action): JsonResponse;

    /**
     * Documentation for the GET /api/v1/tickers/{symbol}/history endpoint.
     */
    #[OA\Get(
        path: '/api/v1/tickers/{symbol}/history',
        summary: 'Get ticker price history',
        description: 'Retrieve historical price data for a ticker',
        operationId: 'getTickerHistory',
        tags: ['Tickers'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'symbol',
                in: 'path',
                description: 'Ticker symbol',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'AAPL')
            ),
            new OA\Parameter(
                name: 'period',
                in: 'query',
                description: 'Time period for history',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['1d', '5d', '1mo', '3mo', '6mo', '1y', '2y', '5y', '10y', 'ytd', 'max'], example: '1mo')
            ),
            new OA\Parameter(
                name: 'interval',
                in: 'query',
                description: 'DataTransferObjects interval',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['1m', '2m', '5m', '15m', '30m', '60m', '90m', '1h', '1d', '5d', '1wk', '1mo', '3mo'], example: '1d')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ticker history retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Ticker history retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/TickerPriceResource')
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Ticker not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function history(string $symbol, \Illuminate\Http\Request $request): JsonResponse;
}
