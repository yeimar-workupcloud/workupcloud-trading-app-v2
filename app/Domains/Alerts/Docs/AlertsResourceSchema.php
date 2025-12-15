<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Docs;

use OpenApi\Attributes as OA;

/**
 * Schema para AlertResource
 */
#[OA\Schema(
    schema: 'AlertResource',
    title: 'Alert Resource',
    description: 'Price alert resource representation',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'id',
            type: 'string',
            format: 'uuid',
            description: 'Unique identifier for the alert',
            example: '123e4567-e89b-12d3-a456-426614174000'
        ),
        new OA\Property(
            property: 'user_id',
            type: 'string',
            format: 'uuid',
            description: 'User who owns the alert',
            example: '987fcdeb-51a2-43d1-9f4e-123456789abc'
        ),
        new OA\Property(
            property: 'ticker_symbol',
            type: 'string',
            description: 'Ticker symbol being monitored',
            example: 'AAPL'
        ),
        new OA\Property(
            property: 'name',
            type: 'string',
            nullable: true,
            description: 'Alert name/description',
            example: 'AAPL Price Alert'
        ),
        new OA\Property(
            property: 'condition',
            type: 'string',
            enum: ['above', 'below', 'equals'],
            description: 'Alert condition',
            example: 'above'
        ),
        new OA\Property(
            property: 'target_price',
            type: 'number',
            format: 'float',
            description: 'Target price for the alert',
            example: 160.00
        ),
        new OA\Property(
            property: 'current_price',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Current price of the ticker',
            example: 150.25
        ),
        new OA\Property(
            property: 'status',
            type: 'string',
            enum: ['active', 'triggered', 'disabled'],
            description: 'Alert status',
            example: 'active'
        ),
        new OA\Property(
            property: 'notification_type',
            type: 'string',
            enum: ['email', 'push', 'both'],
            description: 'Notification method',
            example: 'email'
        ),
        new OA\Property(
            property: 'triggered_at',
            type: 'string',
            format: 'date-time',
            nullable: true,
            description: 'When the alert was triggered',
            example: '2024-01-15T16:30:00Z'
        ),
        new OA\Property(
            property: 'notified_at',
            type: 'string',
            format: 'date-time',
            nullable: true,
            description: 'When the notification was sent',
            example: '2024-01-15T16:31:00Z'
        ),
        new OA\Property(
            property: 'expires_at',
            type: 'string',
            format: 'date-time',
            nullable: true,
            description: 'Alert expiration date',
            example: '2024-02-15T00:00:00Z'
        ),
        new OA\Property(
            property: 'created_at',
            type: 'string',
            format: 'date-time',
            description: 'Record creation timestamp',
            example: '2024-01-15T10:35:00Z'
        ),
        new OA\Property(
            property: 'updated_at',
            type: 'string',
            format: 'date-time',
            description: 'Record last update timestamp',
            example: '2024-01-15T16:30:00Z'
        ),
        new OA\Property(
            property: 'ticker',
            ref: '#/components/schemas/TickerResource',
            description: 'Associated ticker information'
        ),
    ]
)]
final class AlertsResourceSchema
{
    // Esta clase solo existe para definir el schema OpenAPI
}
