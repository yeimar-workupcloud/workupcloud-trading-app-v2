<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Docs;

use App\Http\Requests\IndexConversationsRequest;
use App\Http\Requests\StoreMessageRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait CopilotControllerDoc
{
    #[OA\Get(
        path: '/api/v1/copilot/conversations',
        summary: 'List conversations',
        description: 'Retrieve a paginated list of conversations for the authenticated user',
        security: [['bearerAuth' => []]],
        tags: ['Copilot'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                description: 'Page number for pagination',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)
            ),
            new OA\Parameter(
                name: 'per_page',
                description: 'Number of items per page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conversations retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Conversations retrieved successfully'),
                        'data' => new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/ConversationResource')
                        ),
                    ]
                )
            ),
        ]
    )]
    abstract public function index(IndexConversationsRequest $request): JsonResponse;

    #[OA\Post(
        path: '/api/v1/copilot/conversations',
        summary: 'Create conversation',
        description: 'Create a new conversation for the authenticated user',
        security: [['bearerAuth' => []]],
        tags: ['Copilot'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    'title' => new OA\Property(property: 'title', type: 'string', example: 'Market Analysis Discussion'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Conversation created successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Conversation created successfully'),
                        'data' => new OA\Property(property: 'data', ref: '#/components/schemas/ConversationResource'),
                    ]
                )
            ),
        ]
    )]
    abstract public function store(Request $request): JsonResponse;

    #[OA\Get(
        path: '/api/v1/copilot/conversations/{id}',
        summary: 'Get conversation',
        description: 'Retrieve a specific conversation with its messages',
        security: [['bearerAuth' => []]],
        tags: ['Copilot'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Conversation ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conversation retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Conversation retrieved successfully'),
                        'data' => new OA\Property(
                            property: 'data',
                            properties: [
                                'conversation' => new OA\Property(property: 'conversation', ref: '#/components/schemas/ConversationResource'),
                                'messages' => new OA\Property(
                                    property: 'messages',
                                    type: 'array',
                                    items: new OA\Items(ref: '#/components/schemas/MessageResource')
                                ),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
        ]
    )]
    abstract public function show(string $id);

    #[OA\Delete(
        path: '/api/v1/copilot/conversations/{id}',
        summary: 'Delete conversation',
        description: 'Delete a specific conversation and all its messages',
        security: [['bearerAuth' => []]],
        tags: ['Copilot'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Conversation ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conversation deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Conversation deleted successfully'),
                    ]
                )
            ),
        ]
    )]
    abstract public function destroy(string $id);

    #[OA\Post(
        path: '/api/v1/copilot/conversations/{conversationId}/message',
        summary: 'Send message',
        description: 'Send a message to a conversation and get AI response',
        security: [['bearerAuth' => []]],
        tags: ['Copilot'],
        parameters: [
            new OA\Parameter(
                name: 'conversationId',
                description: 'Conversation ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    'content' => new OA\Property(property: 'content', type: 'string', example: 'What is the current market sentiment for AAPL?'),
                    'stream' => new OA\Property(property: 'stream', type: 'boolean', example: false),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Message sent successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Message sent successfully'),
                        'data' => new OA\Property(property: 'data', ref: '#/components/schemas/MessageResource'),
                    ]
                )
            ),
        ]
    )]
    abstract public function message(StoreMessageRequest $request): JsonResponse|StreamedResponse;

    #[OA\Get(
        path: '/api/v1/copilot/conversations/{conversationId}/history',
        summary: 'Get conversation history',
        description: 'Retrieve all messages in a conversation',
        security: [['bearerAuth' => []]],
        tags: ['Copilot'],
        parameters: [
            new OA\Parameter(
                name: 'conversationId',
                description: 'Conversation ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Messages retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Messages retrieved successfully'),
                        'data' => new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/MessageResource')
                        ),
                    ]
                )
            ),
        ]
    )]
    abstract public function history(string $conversationId);
}
