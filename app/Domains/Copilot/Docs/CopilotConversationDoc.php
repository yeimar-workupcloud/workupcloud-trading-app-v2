<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Docs;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

/**
 * Trait que contiene la documentación OpenAPI para los endpoints de Copilot Conversations.
 */
trait CopilotConversationDoc
{
    /**
     * Documentación del endpoint GET /api/v1/copilot/conversations
     *
     * Lista todas las conversaciones del usuario autenticado.
     */
    #[OA\Get(
        path: '/api/v1/copilot/conversations',
        summary: 'List conversations',
        description: 'Retrieve all conversations for the authenticated user.',
        operationId: 'listCopilotConversations',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of conversations',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'title', type: 'string', nullable: true),
                                    new OA\Property(property: 'message_count', type: 'integer'),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                    new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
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
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint GET /api/v1/copilot/conversations/{id}
     *
     * Obtiene los detalles de una conversación incluyendo todos sus mensajes.
     */
    #[OA\Get(
        path: '/api/v1/copilot/conversations/{id}',
        summary: 'Get conversation details',
        description: 'Retrieve detailed information about a specific conversation, including all associated messages.',
        operationId: 'getCopilotConversation',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Conversation UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conversation details with messages',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'conversation',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'title', type: 'string', nullable: true),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                        new OA\Property(
                            property: 'messages',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'content', type: 'string'),
                                    new OA\Property(property: 'role', type: 'string', enum: ['user', 'assistant']),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                ],
                                type: 'object'
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Conversation not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function show(Request $request, string $id): JsonResponse
    {
        // Implementación en el controlador
    }

    /**
     * Documentación del endpoint DELETE /api/v1/copilot/conversations/{id}
     *
     * Elimina una conversación.
     */
    #[OA\Delete(
        path: '/api/v1/copilot/conversations/{id}',
        summary: 'Delete conversation',
        description: 'Permanently delete a conversation and all its messages. This action cannot be undone.',
        operationId: 'deleteCopilotConversation',
        tags: ['Copilot'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Conversation UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Conversation deleted successfully',
                content: null
            ),
            new OA\Response(
                response: 404,
                description: 'Conversation not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function destroy(Request $request, string $id): JsonResponse
    {
        // Implementación en el controlador
    }
}
