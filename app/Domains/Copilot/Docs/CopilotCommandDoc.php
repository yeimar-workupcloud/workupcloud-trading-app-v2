<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Docs;

use App\Http\Requests\Api\v1\Copilot\ExecuteCopilotCommandRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para el endpoint de Copilot Commands.
 */
trait CopilotCommandDoc
{
    /**
     * Documentación del endpoint POST /api/v1/copilot/commands
     *
     * Ejecuta un comando estructurado en el Copilot (bypass del parser conversacional para velocidad).
     */
    #[OA\Post(
        path: '/api/v1/copilot/commands',
        summary: 'Execute Copilot command',
        description: 'Execute a structured command directly, bypassing the conversational parser for faster execution. Useful for programmatic interactions.',
        operationId: 'executeCopilotCommand',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Command to execute',
            content: new OA\JsonContent(
                required: ['command'],
                properties: [
                    new OA\Property(
                        property: 'command',
                        type: 'string',
                        example: 'get_quote:AAPL',
                        description: 'Structured command to execute (format: action:params)',
                        maxLength: 500
                    ),
                    new OA\Property(
                        property: 'parameters',
                        type: 'object',
                        nullable: true,
                        description: 'Additional command parameters'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Command executed successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'status',
                            type: 'string',
                            example: 'executed'
                        ),
                        new OA\Property(
                            property: 'command',
                            type: 'string',
                            example: 'get_quote:AAPL'
                        ),
                        new OA\Property(
                            property: 'result',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'message', type: 'string'),
                                new OA\Property(property: 'data', type: 'object'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error or invalid command',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
        ]
    )]
    public function __invoke(ExecuteCopilotCommandRequest $request): JsonResponse
    {
        // Implementación en el controlador
    }
}
