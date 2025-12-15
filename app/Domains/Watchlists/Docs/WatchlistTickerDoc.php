<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Docs;

use App\Http\Requests\Api\v1\Tickers\AddTickerToWatchlistRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para los endpoints de Watchlist Tickers.
 */
trait WatchlistTickerDoc
{
    /**
     * Documentación del endpoint GET /api/v1/watchlists/{watchlist_id}/tickers
     *
     * Lista todos los tickers en una watchlist específica.
     */
    #[OA\Get(
        path: '/api/v1/watchlists/{watchlist_id}/tickers',
        summary: 'List tickers in watchlist',
        description: 'Retrieve all tickers (stocks) associated with a specific watchlist.',
        operationId: 'listWatchlistTickers',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'watchlist_id',
                in: 'path',
                required: true,
                description: 'Watchlist UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid', example: '019a5e11-412d-710a-a4c0-522630ac53e3')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of tickers in the watchlist',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/Stock')
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Watchlist not found or access denied',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function index(string $watchlistId): AnonymousResourceCollection
    {
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint POST /api/v1/watchlists/{watchlist_id}/tickers
     *
     * Agrega un ticker a una watchlist.
     */
    #[OA\Post(
        path: '/api/v1/watchlists/{watchlist_id}/tickers',
        summary: 'Add ticker to watchlist',
        description: 'Add a ticker (stock) to a specific watchlist. The ticker symbol must be valid.',
        operationId: 'addTickerToWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'watchlist_id',
                in: 'path',
                required: true,
                description: 'Watchlist UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Ticker symbol to add',
            content: new OA\JsonContent(
                required: ['ticker'],
                properties: [
                    new OA\Property(
                        property: 'ticker',
                        type: 'string',
                        example: 'AAPL',
                        description: 'Stock ticker symbol (e.g., AAPL, MSFT, GOOGL)',
                        maxLength: 10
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
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Ticker added to watchlist successfully'
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Watchlist not found or ticker not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error or ticker already in watchlist',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
        ]
    )]
    public function store(AddTickerToWatchlistRequest $request, string $watchlistId): JsonResponse
    {
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint DELETE /api/v1/watchlists/{watchlist_id}/tickers/{ticker}
     *
     * Elimina un ticker de una watchlist.
     */
    #[OA\Delete(
        path: '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}',
        summary: 'Remove ticker from watchlist',
        description: 'Remove a ticker (stock) from a specific watchlist.',
        operationId: 'removeTickerFromWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'watchlist_id',
                in: 'path',
                required: true,
                description: 'Watchlist UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'ticker',
                in: 'path',
                required: true,
                description: 'Ticker symbol to remove',
                schema: new OA\Schema(type: 'string', example: 'AAPL')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ticker removed from watchlist successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Ticker removed from watchlist successfully'
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Watchlist or ticker not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function destroy(string $watchlistId, string $ticker): JsonResponse
    {
        // Implementación en el controlador
    }
}
