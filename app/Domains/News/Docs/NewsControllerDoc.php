<?php

declare(strict_types=1);

namespace App\Domains\News\Docs;

use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el NewsController.
 */
trait NewsControllerDoc
{
    /**
     * Documentación del endpoint GET /api/v1/news
     */
    #[OA\Get(
        path: '/api/v1/news',
        summary: 'List news articles',
        description: 'Retrieve a paginated list of news articles with optional filtering',
        operationId: 'listNews',
        tags: ['News'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Page number for pagination',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                description: 'Items per page',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15)
            ),
            new OA\Parameter(
                name: 'search',
                in: 'query',
                description: 'Search term for filtering news',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'Apple earnings')
            ),
            new OA\Parameter(
                name: 'ticker',
                in: 'query',
                description: 'Filter by ticker symbol',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'AAPL')
            ),
            new OA\Parameter(
                name: 'source',
                in: 'query',
                description: 'Filter by news source',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'Reuters')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'News list retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'News retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/NewsResource')
                        ),
                        new OA\Property(
                            property: 'meta',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                                new OA\Property(property: 'total', type: 'integer', example: 100),
                                new OA\Property(property: 'last_page', type: 'integer', example: 7),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function index(\App\Http\Requests\Api\v1\News\IndexNewsRequest $request): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint GET /api/v1/news/{id}
     */
    #[OA\Get(
        path: '/api/v1/news/{id}',
        summary: 'Get news article',
        description: 'Retrieve a specific news article by its ID',
        operationId: 'getNews',
        tags: ['News'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'News article UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'News article retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'News retrieved successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/NewsResource'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'News article not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function show(string $id): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint POST /api/v1/news
     */
    #[OA\Post(
        path: '/api/v1/news',
        summary: 'Trigger news synchronization',
        description: 'Start news synchronization process for a specific ticker symbol',
        operationId: 'triggerNewsSync',
        tags: ['News'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'News sync parameters',
            content: new OA\JsonContent(
                required: ['symbol'],
                properties: [
                    new OA\Property(
                        property: 'symbol',
                        type: 'string',
                        example: 'AAPL',
                        description: 'Ticker symbol to sync news for',
                        maxLength: 10
                    ),
                    new OA\Property(
                        property: 'days',
                        type: 'integer',
                        example: 7,
                        description: 'Number of days to fetch news for',
                        minimum: 1,
                        maximum: 30
                    ),
                    new OA\Property(
                        property: 'include_general',
                        type: 'boolean',
                        example: false,
                        description: 'Include general market news'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 202,
                description: 'News synchronization started',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'News synchronization started for AAPL'),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'batch_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'symbol', type: 'string', example: 'AAPL'),
                                new OA\Property(property: 'days', type: 'integer', example: 7),
                                new OA\Property(property: 'include_general', type: 'boolean', example: false),
                                new OA\Property(
                                    property: '_links',
                                    properties: [
                                        new OA\Property(property: 'batch_status', type: 'string', format: 'url'),
                                        new OA\Property(property: 'batch_stream', type: 'string', format: 'url'),
                                    ],
                                    type: 'object'
                                ),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function store(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint GET /api/v1/news/general
     */
    #[OA\Get(
        path: '/api/v1/news/general',
        summary: 'Get general news',
        description: 'Retrieve general market news articles',
        operationId: 'getGeneralNews',
        tags: ['News'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                description: 'Number of articles to retrieve',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 50, example: 20)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'General news retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'General news retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/NewsResource')
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function general(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint GET /api/v1/news/ticker/{symbol}
     */
    #[OA\Get(
        path: '/api/v1/news/ticker/{symbol}',
        summary: 'Get news for ticker',
        description: 'Retrieve news articles for a specific ticker symbol',
        operationId: 'getNewsForTicker',
        tags: ['News'],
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
                name: 'days',
                in: 'query',
                description: 'Number of days to look back',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 30, example: 7)
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                description: 'Number of articles to retrieve',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 50)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'News for ticker retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'News for AAPL retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/NewsResource')
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function ticker(string $symbol, \Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint GET /api/v1/news/tickers
     */
    #[OA\Get(
        path: '/api/v1/news/tickers',
        summary: 'Get news for multiple tickers',
        description: 'Retrieve news articles for multiple ticker symbols',
        operationId: 'getNewsForTickers',
        tags: ['News'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'symbols',
                in: 'query',
                description: 'Comma-separated ticker symbols',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'AAPL,MSFT,GOOGL')
            ),
            new OA\Parameter(
                name: 'days',
                in: 'query',
                description: 'Number of days to look back',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 30, example: 7)
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                description: 'Number of articles to retrieve',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 200, example: 100)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'News for multiple tickers retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'News for multiple tickers retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/NewsResource')
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function tickers(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse;
}
