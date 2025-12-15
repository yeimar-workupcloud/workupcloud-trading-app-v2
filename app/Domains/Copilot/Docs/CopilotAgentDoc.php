<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Docs;

use App\Http\Requests\Api\v1\Copilot\StoreCopilotAgentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;
use RuntimeException;

/**
 * Trait que contiene la documentación OpenAPI para los endpoints de Copilot Agents.
 */
trait CopilotAgentDoc
{
    /**
     * Documentación del endpoint GET /api/v1/copilot/agents
     *
     * Lista todos los trading agents del usuario autenticado.
     */
    #[OA\Get(
        path: '/api/v1/copilot/agents',
        summary: 'List trading agents',
        description: 'Retrieve all trading agents configured by the authenticated user.',
        operationId: 'listCopilotAgents',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of trading agents',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'name', type: 'string', example: 'Scalper Bot'),
                                    new OA\Property(property: 'type', type: 'string', enum: ['scalper', 'swing', 'trend', 'mean_reversion', 'momentum', 'arbitrage', 'custom']),
                                    new OA\Property(property: 'risk_level', type: 'string', enum: ['low', 'medium', 'high']),
                                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'paused', 'stopped']),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                ],
                                type: 'object'
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        // Este método solo contiene documentación OpenAPI
        // La implementación real está en el controlador
        throw new RuntimeException('This method should not be called directly. It only contains OpenAPI documentation.');
    }

    /**
     * Documentación del endpoint POST /api/v1/copilot/agents
     *
     * Crea un nuevo trading agent.
     */
    #[OA\Post(
        path: '/api/v1/copilot/agents',
        summary: 'Create trading agent',
        description: 'Create a new AI-powered trading agent with specified strategy and configuration.',
        operationId: 'createCopilotAgent',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Agent creation data',
            content: new OA\JsonContent(
                required: ['name', 'type', 'risk_level', 'initial_capital'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Scalper Bot',
                        description: 'Agent name',
                        maxLength: 255
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        nullable: true,
                        example: 'High-frequency scalping bot for volatile stocks',
                        maxLength: 1000
                    ),
                    new OA\Property(
                        property: 'type',
                        type: 'string',
                        enum: ['scalper', 'swing', 'trend', 'mean_reversion', 'momentum', 'arbitrage', 'custom'],
                        example: 'scalper',
                        description: 'Trading strategy type'
                    ),
                    new OA\Property(
                        property: 'risk_level',
                        type: 'string',
                        enum: ['low', 'medium', 'high'],
                        example: 'medium',
                        description: 'Risk tolerance level'
                    ),
                    new OA\Property(
                        property: 'initial_capital',
                        type: 'number',
                        format: 'float',
                        example: 10000,
                        description: 'Initial capital for trading (minimum 100)',
                        minimum: 100
                    ),
                    new OA\Property(
                        property: 'tickers',
                        type: 'array',
                        items: new OA\Items(type: 'string', example: 'AAPL'),
                        nullable: true,
                        description: 'List of ticker symbols to trade'
                    ),
                    new OA\Property(
                        property: 'strategy',
                        type: 'string',
                        nullable: true,
                        example: 'Buy when RSI < 30, sell when RSI > 70',
                        description: 'Custom strategy prompt',
                        maxLength: 5000
                    ),
                    new OA\Property(
                        property: 'is_dry_run',
                        type: 'boolean',
                        example: true,
                        nullable: true,
                        description: 'Whether to run in simulation mode'
                    ),
                    new OA\Property(
                        property: 'configuration',
                        type: 'object',
                        nullable: true,
                        description: 'Additional configuration options'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Agent created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            description: 'Created agent data'
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
        ]
    )]
    public function store(StoreCopilotAgentRequest $request): JsonResponse
    {
        // Este método solo contiene documentación OpenAPI
        // La implementación real está en el controlador
        throw new RuntimeException('This method should not be called directly. It only contains OpenAPI documentation.');
    }

    /**
     * Documentación del endpoint GET /api/v1/copilot/agents/{id}
     *
     * Obtiene los detalles de un agent específico.
     */
    #[OA\Get(
        path: '/api/v1/copilot/agents/{id}',
        summary: 'Get agent details',
        description: 'Retrieve detailed information about a specific trading agent.',
        operationId: 'getCopilotAgent',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Agent UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Agent details',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'name', type: 'string'),
                        new OA\Property(property: 'type', type: 'string'),
                        new OA\Property(property: 'risk_level', type: 'string'),
                        new OA\Property(property: 'status', type: 'string'),
                        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Agent not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function show(Request $request, string $id): mixed
    {
        // Este método solo contiene documentación OpenAPI
        // La implementación real está en el controlador
        throw new RuntimeException('This method should not be called directly. It only contains OpenAPI documentation.');
    }

    /**
     * Documentación del endpoint POST /api/v1/copilot/agents/{id}/toggle
     *
     * Activa o pausa un agent.
     */
    #[OA\Post(
        path: '/api/v1/copilot/agents/{id}/toggle',
        summary: 'Toggle agent status',
        description: 'Pause or resume a trading agent. This will change the agent status between active and paused.',
        operationId: 'toggleCopilotAgent',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Agent UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Agent status toggled successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Agent paused successfully'
                        ),
                        new OA\Property(
                            property: 'status',
                            type: 'string',
                            enum: ['active', 'paused', 'stopped'],
                            example: 'paused'
                        ),
                        new OA\Property(
                            property: '_links',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'self', type: 'string', format: 'uri'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Agent not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function toggle(Request $request, string $id): JsonResponse
    {
        // Este método solo contiene documentación OpenAPI
        // La implementación real está en el controlador
        throw new RuntimeException('This method should not be called directly. It only contains OpenAPI documentation.');
    }

    /**
     * Documentación del endpoint DELETE /api/v1/copilot/agents/{id}
     *
     * Elimina un agent.
     */
    #[OA\Delete(
        path: '/api/v1/copilot/agents/{id}',
        summary: 'Delete agent',
        description: 'Permanently delete a trading agent. This action cannot be undone.',
        operationId: 'deleteCopilotAgent',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Agent UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Agent deleted successfully',
                content: null
            ),
            new OA\Response(
                response: 404,
                description: 'Agent not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function destroy(Request $request, string $id): JsonResponse
    {
        // Este método solo contiene documentación OpenAPI
        // La implementación real está en el controlador
        throw new RuntimeException('This method should not be called directly. It only contains OpenAPI documentation.');
    }
}
