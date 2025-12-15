<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Docs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ConversationResource',
    title: 'Conversation Resource',
    description: 'Conversation resource representation',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '550e8400-e29b-41d4-a716-446655440000'),
        new OA\Property(property: 'title', type: 'string', example: 'Market Analysis Discussion'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid', example: '550e8400-e29b-41d4-a716-446655440001'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-12-03T10:00:00Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-12-03T10:30:00Z'),
    ],
    type: 'object'
)]
final class ConversationResourceSchema
{
}

#[OA\Schema(
    schema: 'MessageResource',
    title: 'Message Resource',
    description: 'Message resource representation',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '550e8400-e29b-41d4-a716-446655440002'),
        new OA\Property(property: 'conversation_id', type: 'string', format: 'uuid', example: '550e8400-e29b-41d4-a716-446655440000'),
        new OA\Property(property: 'role', type: 'string', enum: ['user', 'assistant'], example: 'user'),
        new OA\Property(property: 'content', type: 'string', example: 'What is the current market sentiment for AAPL?'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-12-03T10:00:00Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-12-03T10:00:00Z'),
    ],
    type: 'object'
)]
final class MessageResourceSchema
{
}

#[OA\Schema(
    schema: 'CopilotResourceSchema',
    title: 'Copilot Resource Schema',
    description: 'Schema definitions for Copilot domain resources'
)]
final class CopilotResourceSchema
{
    // This class serves as a container for the schema definitions above
}
