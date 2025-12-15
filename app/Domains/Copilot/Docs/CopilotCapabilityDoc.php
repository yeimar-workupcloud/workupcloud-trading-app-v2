<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Docs;

use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el endpoint de Copilot Capabilities.
 */
trait CopilotCapabilityDoc
{
    /**
     * Documentación del endpoint GET /api/v1/copilot/capabilities
     *
     * Obtiene las capacidades y características disponibles del Copilot.
     */
    #[OA\Get(
        path: '/api/v1/copilot/capabilities',
        summary: 'Get Copilot capabilities',
        description: 'Retrieve information about available Copilot features, models, and tools.',
        operationId: 'getCopilotCapabilities',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Copilot capabilities',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'object',
                            type: 'string',
                            example: 'copilot.capabilities'
                        ),
                        new OA\Property(
                            property: 'models',
                            type: 'array',
                            items: new OA\Items(type: 'string', example: 'gpt-4o'),
                            example: ['gpt-4o', 'claude-3.5-sonnet']
                        ),
                        new OA\Property(
                            property: 'features',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'streaming', type: 'boolean', example: true),
                                new OA\Property(property: 'tool_calling', type: 'boolean', example: true),
                                new OA\Property(property: 'image_analysis', type: 'boolean', example: false),
                            ]
                        ),
                        new OA\Property(
                            property: 'tools',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'name', type: 'string', example: 'generate_insight'),
                                    new OA\Property(property: 'description', type: 'string', example: 'Generates a technical and fundamental analysis for a ticker.'),
                                ],
                                type: 'object'
                            )
                        ),
                        new OA\Property(
                            property: '_links',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'self', type: 'string', format: 'uri'),
                                new OA\Property(property: 'chat', type: 'string', format: 'uri'),
                            ]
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
    public function __invoke(): JsonResponse
    {
        // Implementación en el controlador
    }
}
