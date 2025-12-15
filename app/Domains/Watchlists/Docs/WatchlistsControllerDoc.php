<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Docs;

use App\Domains\Watchlists\Actions\CreateWatchlistAction;
use App\Domains\Watchlists\Actions\DeleteWatchlistAction;
use App\Domains\Watchlists\Actions\ListWatchlistsAction;
use App\Domains\Watchlists\Actions\UpdateWatchlistAction;
use App\Domains\Watchlists\Http\Requests\IndexWatchlistRequest;
use App\Domains\Watchlists\Http\Requests\StoreWatchlistRequest;
use App\Domains\Watchlists\Http\Requests\UpdateWatchlistRequest;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el WatchlistController.
 */
trait WatchlistsControllerDoc
{
    /**
     * Documentación del endpoint GET /api/v1/watchlists
     */
    #[OA\Get(
        path: '/api/v1/watchlists',
        summary: 'List user watchlists',
        description: 'Retrieve a list of user watchlists with their tickers',
        operationId: 'listWatchlists',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'include_tickers',
                in: 'query',
                description: 'Include ticker details in response',
                required: false,
                schema: new OA\Schema(type: 'boolean', example: true)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Watchlists retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Watchlists retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/WatchlistResource')
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function index(IndexWatchlistRequest $request, ListWatchlistsAction $action): JsonResponse;

    /**
     * Documentación del endpoint GET /api/v1/watchlists/{id}
     */
    #[OA\Get(
        path: '/api/v1/watchlists/{id}',
        summary: 'Get watchlist details',
        description: 'Retrieve detailed information for a specific watchlist',
        operationId: 'getWatchlist',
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
                description: 'Watchlist details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Watchlist retrieved successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/WatchlistResource'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Watchlist not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function show(Watchlist $watchlist): JsonResponse;

    /**
     * Documentación del endpoint POST /api/v1/watchlists
     */
    #[OA\Post(
        path: '/api/v1/watchlists',
        summary: 'Create watchlist',
        description: 'Create a new watchlist for the authenticated user',
        operationId: 'createWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Watchlist data',
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Tech Stocks',
                        description: 'Watchlist name',
                        maxLength: 255
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        example: 'Technology sector stocks to monitor',
                        description: 'Watchlist description',
                        maxLength: 1000
                    ),
                    new OA\Property(
                        property: 'is_public',
                        type: 'boolean',
                        example: false,
                        description: 'Whether the watchlist is public'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Watchlist created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Watchlist created successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/WatchlistResource'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function store(StoreWatchlistRequest $request, CreateWatchlistAction $action): JsonResponse;

    /**
     * Documentación del endpoint PUT /api/v1/watchlists/{id}
     */
    #[OA\Put(
        path: '/api/v1/watchlists/{id}',
        summary: 'Update watchlist',
        description: 'Update an existing watchlist',
        operationId: 'updateWatchlist',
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
            description: 'Updated watchlist data',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Updated Tech Stocks',
                        description: 'Watchlist name'
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        example: 'Updated description',
                        description: 'Watchlist description'
                    ),
                    new OA\Property(
                        property: 'is_public',
                        type: 'boolean',
                        example: true,
                        description: 'Whether the watchlist is public'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Watchlist updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Watchlist updated successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/WatchlistResource'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Watchlist not found'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function update(UpdateWatchlistRequest $request, Watchlist $watchlist, UpdateWatchlistAction $action): JsonResponse;

    /**
     * Documentación del endpoint DELETE /api/v1/watchlists/{id}
     */
    #[OA\Delete(
        path: '/api/v1/watchlists/{id}',
        summary: 'Delete watchlist',
        description: 'Remove a watchlist from the system',
        operationId: 'deleteWatchlist',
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
                response: 204,
                description: 'Watchlist deleted successfully',
            ),
            new OA\Response(response: 404, description: 'Watchlist not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function destroy(Watchlist $watchlist, DeleteWatchlistAction $action): JsonResponse;
}
