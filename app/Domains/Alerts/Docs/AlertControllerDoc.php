<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Docs;

use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el AlertController.
 */
trait AlertControllerDoc
{
    /**
     * Documentación del endpoint GET /api/v1/alerts
     */
    #[OA\Get(
        path: '/api/v1/alerts',
        summary: 'List user alerts',
        description: 'Retrieve a paginated list of user alerts with optional filtering',
        operationId: 'listAlerts',
        tags: ['Alerts'],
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
                name: 'status',
                in: 'query',
                description: 'Filter by alert status',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['active', 'triggered', 'disabled'], example: 'active')
            ),
            new OA\Parameter(
                name: 'ticker',
                in: 'query',
                description: 'Filter by ticker symbol',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'AAPL')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Alerts list retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Alerts retrieved successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/AlertResource')
                        ),
                        new OA\Property(
                            property: 'meta',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                                new OA\Property(property: 'total', type: 'integer', example: 25),
                                new OA\Property(property: 'last_page', type: 'integer', example: 2),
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
    abstract public function index(
        \Illuminate\Http\Request $request,
        \App\Domains\Alerts\Actions\ListAlertsAction $action,
    ): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint GET /api/v1/alerts/{id}
     */
    #[OA\Get(
        path: '/api/v1/alerts/{id}',
        summary: 'Get alert details',
        description: 'Retrieve detailed information for a specific alert',
        operationId: 'getAlert',
        tags: ['Alerts'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Alert UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Alert details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Alert retrieved successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/AlertResource'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Alert not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function show(
        \App\Domains\Alerts\Models\Alert $alert,
        \App\Domains\Alerts\Actions\GetAlertAction $action,
    ): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint POST /api/v1/alerts
     */
    #[OA\Post(
        path: '/api/v1/alerts',
        summary: 'Create alert',
        description: 'Create a new price alert for a ticker',
        operationId: 'createAlert',
        tags: ['Alerts'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Alert data',
            content: new OA\JsonContent(
                required: ['ticker_symbol', 'condition', 'target_price'],
                properties: [
                    new OA\Property(
                        property: 'ticker_symbol',
                        type: 'string',
                        example: 'AAPL',
                        description: 'Ticker symbol to monitor',
                        maxLength: 10
                    ),
                    new OA\Property(
                        property: 'condition',
                        type: 'string',
                        enum: ['above', 'below', 'equals'],
                        example: 'above',
                        description: 'Alert condition'
                    ),
                    new OA\Property(
                        property: 'target_price',
                        type: 'number',
                        format: 'float',
                        example: 160.00,
                        description: 'Target price for the alert',
                        minimum: 0
                    ),
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'AAPL Price Alert',
                        description: 'Alert name/description',
                        maxLength: 255
                    ),
                    new OA\Property(
                        property: 'notification_type',
                        type: 'string',
                        enum: ['email', 'push', 'both'],
                        example: 'email',
                        description: 'Notification method'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Alert created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Alert created successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/AlertResource'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function store(
        \App\Http\Requests\Api\v1\StoreAlertRequest $request,
        \App\Domains\Alerts\Actions\CreateAlertAction $action,
    ): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint PUT /api/v1/alerts/{id}
     */
    #[OA\Put(
        path: '/api/v1/alerts/{id}',
        summary: 'Update alert',
        description: 'Update an existing alert',
        operationId: 'updateAlert',
        tags: ['Alerts'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Alert UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Updated alert data',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'condition',
                        type: 'string',
                        enum: ['above', 'below', 'equals'],
                        example: 'below',
                        description: 'Alert condition'
                    ),
                    new OA\Property(
                        property: 'target_price',
                        type: 'number',
                        format: 'float',
                        example: 140.00,
                        description: 'Target price for the alert'
                    ),
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Updated AAPL Alert',
                        description: 'Alert name/description'
                    ),
                    new OA\Property(
                        property: 'notification_type',
                        type: 'string',
                        enum: ['email', 'push', 'both'],
                        example: 'both',
                        description: 'Notification method'
                    ),
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        enum: ['active', 'disabled'],
                        example: 'active',
                        description: 'Alert status'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Alert updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Alert updated successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/AlertResource'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Alert not found'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function update(
        \App\Domains\Alerts\Models\Alert $alert,
        \App\Http\Requests\Api\v1\UpdateAlertRequest $request,
        \App\Domains\Alerts\Actions\UpdateAlertAction $action,
    ): \Illuminate\Http\JsonResponse;

    /**
     * Documentación del endpoint DELETE /api/v1/alerts/{id}
     */
    #[OA\Delete(
        path: '/api/v1/alerts/{id}',
        summary: 'Delete alert',
        description: 'Remove an alert from the system',
        operationId: 'deleteAlert',
        tags: ['Alerts'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Alert UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Alert deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Alert deleted successfully'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Alert not found'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    abstract public function destroy(
        \App\Domains\Alerts\Models\Alert $alert,
        \App\Domains\Alerts\Actions\DeleteAlertAction $action,
    ): \Symfony\Component\HttpFoundation\Response;
}
