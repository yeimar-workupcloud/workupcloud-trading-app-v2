<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Docs;

use App\Domains\Watchlists\Models\Watchlist;
use App\Http\Requests\Api\v1\Tickers\StoreWatchlistRequest;
use App\Http\Requests\Api\v1\Tickers\UpdateWatchlistRequest;
use App\Http\Resources\Api\v1\Tickers\WatchlistResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene toda la documentación OpenAPI para los endpoints de Watchlists.
 *
 * Este trait separa la documentación de la lógica del controlador,
 * manteniendo el código limpio y organizado.
 */
trait WatchlistDoc
{
    /**
     * Documentación del endpoint GET /api/v1/watchlists
     *
     * Lista todas las watchlists del usuario autenticado con paginación.
     */
    #[OA\Get(
        path: '/api/v1/watchlists',
        summary: 'List all watchlists',
        description: 'Retrieve a paginated list of watchlists for the authenticated user. Supports filtering and sorting.',
        operationId: 'listWatchlists',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Page number for pagination',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1, minimum: 1)
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                description: 'Number of items per page',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 15, minimum: 1, maximum: 100)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful response with paginated watchlists',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/WatchlistWithLinks')
                        ),
                        new OA\Property(
                            property: 'meta',
                            ref: '#/components/schemas/PaginationMeta'
                        ),
                        new OA\Property(
                            property: '_links',
                            ref: '#/components/schemas/PaginationLinks'
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated - Invalid or missing authentication token',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint POST /api/v1/watchlists
     *
     * Crea una nueva watchlist para el usuario autenticado.
     */
    #[OA\Post(
        path: '/api/v1/watchlists',
        summary: 'Create a new watchlist',
        description: 'Create a new watchlist for the authenticated user. Only one watchlist can be marked as default per user.',
        operationId: 'createWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Watchlist creation data',
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'My Tech Portfolio',
                        description: 'Name of the watchlist',
                        maxLength: 255
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        nullable: true,
                        example: 'Technology stocks with AI focus',
                        description: 'Optional description of the watchlist',
                        maxLength: 1000
                    ),
                    new OA\Property(
                        property: 'is_default',
                        type: 'boolean',
                        example: false,
                        description: 'Whether this watchlist should be the default one'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Watchlist created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/WatchlistWithLinks')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error - Invalid input data',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function store(StoreWatchlistRequest $request): JsonResponse
    {
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint GET /api/v1/watchlists/{id}
     *
     * Obtiene los detalles de una watchlist específica incluyendo sus stocks.
     */
    #[OA\Get(
        path: '/api/v1/watchlists/{id}',
        summary: 'Get watchlist details',
        description: 'Retrieve detailed information about a specific watchlist, including all associated stocks.',
        operationId: 'getWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Watchlist UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid', example: '019a5e11-412d-710a-a4c0-522630ac53e3')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Watchlist details with stocks',
                content: new OA\JsonContent(ref: '#/components/schemas/WatchlistWithLinks')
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
    public function show(Watchlist $watchlist): WatchlistResource
    {
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint PUT/PATCH /api/v1/watchlists/{id}
     *
     * Actualiza una watchlist existente.
     */
    #[OA\Put(
        path: '/api/v1/watchlists/{id}',
        summary: 'Update watchlist',
        description: 'Update an existing watchlist. Only the owner can update their watchlists.',
        operationId: 'updateWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Watchlist UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: false,
            description: 'Watchlist update data',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Updated Portfolio Name',
                        maxLength: 255
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        nullable: true,
                        example: 'Updated description',
                        maxLength: 1000
                    ),
                    new OA\Property(
                        property: 'is_default',
                        type: 'boolean',
                        example: true
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Watchlist updated successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/WatchlistWithLinks')
            ),
            new OA\Response(
                response: 404,
                description: 'Watchlist not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
        ]
    )]
    public function update(UpdateWatchlistRequest $request, Watchlist $watchlist): WatchlistResource
    {
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint DELETE /api/v1/watchlists/{id}
     *
     * Elimina una watchlist. No se puede eliminar la watchlist por defecto.
     */
    #[OA\Delete(
        path: '/api/v1/watchlists/{id}',
        summary: 'Delete watchlist',
        description: 'Delete a watchlist. The default watchlist cannot be deleted. All associated stocks will be removed from the watchlist.',
        operationId: 'deleteWatchlist',
        tags: ['Watchlists'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Watchlist UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Watchlist deleted successfully',
                content: null
            ),
            new OA\Response(
                response: 404,
                description: 'Watchlist not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'Cannot delete default watchlist',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function destroy(Watchlist $watchlist): Response
    {
        // Implementación en el controlador
    }
}
