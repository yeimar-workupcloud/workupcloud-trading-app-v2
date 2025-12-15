<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Docs;

use OpenApi\Attributes as OA;

/**
 * Schema para WatchlistTickerResource
 */
#[OA\Schema(
    schema: 'WatchlistTickerResource',
    title: 'Watchlist Ticker Resource',
    description: 'Ticker within a watchlist',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'id',
            type: 'string',
            format: 'uuid',
            description: 'Watchlist ticker relationship ID',
            example: '456e7890-e12b-34c5-d678-901234567890'
        ),
        new OA\Property(
            property: 'ticker_symbol',
            type: 'string',
            description: 'Ticker symbol',
            example: 'AAPL'
        ),
        new OA\Property(
            property: 'added_at',
            type: 'string',
            format: 'date-time',
            description: 'When the ticker was added to the watchlist',
            example: '2024-01-15T14:20:00Z'
        ),
        new OA\Property(
            property: 'position',
            type: 'integer',
            nullable: true,
            description: 'Position/order in the watchlist',
            example: 1
        ),
        new OA\Property(
            property: 'ticker',
            ref: '#/components/schemas/TickerResource',
            description: 'Full ticker information (when included)'
        ),
    ]
)]
final class WatchlistTickerResourceSchema {}
