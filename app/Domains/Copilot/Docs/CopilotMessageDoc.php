<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Docs;

use App\Domains\Copilot\Http\Requests\StoreCopilotMessageRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Trait que contiene la documentación OpenAPI para el endpoint de Copilot Messages.
 */
trait CopilotMessageDoc
{
    /**
     * Documentación del endpoint POST /api/v1/copilot/messages
     *
     * Envía un mensaje al Copilot y recibe una respuesta. Soporta streaming SSE.
     */
    #[OA\Post(
        path: '/api/v1/copilot/messages',
        summary: 'Send message to Copilot',
        description: 'Send a message to the AI Copilot and receive a response. Supports both standard JSON and Server-Sent Events (SSE) streaming responses.',
        operationId: 'sendCopilotMessage',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Message data',
            content: new OA\JsonContent(
                required: ['message'],
                properties: [
                    new OA\Property(
                        property: 'message',
                        type: 'string',
                        example: 'What is the current price of AAPL?',
                        description: 'User message to send to Copilot',
                        maxLength: 5000
                    ),
                    new OA\Property(
                        property: 'ticker',
                        type: 'string',
                        example: 'AAPL',
                        nullable: true,
                        description: 'Optional ticker symbol for context',
                        maxLength: 10
                    ),
                    new OA\Property(
                        property: 'conversation_id',
                        type: 'string',
                        format: 'uuid',
                        nullable: true,
                        description: 'Optional conversation ID to continue an existing conversation'
                    ),
                    new OA\Property(
                        property: 'model',
                        type: 'string',
                        enum: ['gpt-4o', 'claude-3-5-sonnet', 'perplexity'],
                        example: 'gpt-4o',
                        nullable: true,
                        description: 'AI model to use (defaults to gpt-4o)'
                    ),
                    new OA\Property(
                        property: 'stream',
                        type: 'boolean',
                        example: false,
                        nullable: true,
                        description: 'Whether to use SSE streaming (defaults to false)'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Message response (JSON or SSE stream)',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'id',
                            type: 'string',
                            format: 'uuid'
                        ),
                        new OA\Property(
                            property: 'content',
                            type: 'string',
                            example: 'The current price of AAPL is $150.25...'
                        ),
                        new OA\Property(
                            property: 'role',
                            type: 'string',
                            example: 'assistant'
                        ),
                        new OA\Property(
                            property: 'conversation_id',
                            type: 'string',
                            format: 'uuid'
                        ),
                        new OA\Property(
                            property: 'created_at',
                            type: 'string',
                            format: 'date-time'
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
    public function __invoke(StoreCopilotMessageRequest $request): JsonResponse|StreamedResponse
    {
    }
}
