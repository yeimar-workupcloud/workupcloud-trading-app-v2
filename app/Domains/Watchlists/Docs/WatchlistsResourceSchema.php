<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Docs;

use OpenApi\Attributes as OA;

/**
 * Schema para WatchlistResource
 */
#[OA\Schema(
    schema: 'WatchlistResource',
    title: 'Watchlist Resource',
    description: 'Watchlist resource representation',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'id',
            type: 'string',
            format: 'uuid',
            description: 'Unique identifier for the watchlist',
            example: '123e4567-e89b-12d3-a456-426614174000'
        ),
        new OA\Property(
            property: 'user_id',
            type: 'string',
            format: 'uuid',
            description: 'User who owns the watchlist',
            example: '987fcdeb-51a2-43d1-9f4e-123456789abc'
        ),
        new OA\Property(
            property: 'name',
            type: 'string',
            description: 'Watchlist name',
            example: 'Tech Stocks'
        ),
        new OA\Property(
            property: 'description',
            type: 'string',
            nullable: true,
            description: 'Watchlist description',
            example: 'Technology sector stocks to monitor'
        ),
        new OA\Property(
            property: 'is_public',
            type: 'boolean',
            description: 'Whether the watchlist is public',
            example: false
        ),
        new OA\Property(
            property: 'tickers_count',
            type: 'integer',
            description: 'Number of tickers in the watchlist',
            example: 5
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
            property: 'tickers',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/WatchlistTickerResource'),
            description: 'Tickers in the watchlist (when included)'
        ),
    ]
)]
final class WatchlistsResourceSchema
{
    // Esta clase solo existe para definir el schema OpenAPI
}
