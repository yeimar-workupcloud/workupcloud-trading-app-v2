<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Docs;

use OpenApi\Attributes as OA;

/**
 * Schema para TickerResource
 */
#[OA\Schema(
    schema: 'TickerResource',
    title: 'Ticker Resource',
    description: 'Ticker symbol resource representation',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'id',
            type: 'string',
            format: 'uuid',
            description: 'Unique identifier for the ticker',
            example: '123e4567-e89b-12d3-a456-426614174000'
        ),
        new OA\Property(
            property: 'symbol',
            type: 'string',
            description: 'Ticker symbol',
            example: 'AAPL'
        ),
        new OA\Property(
            property: 'name',
            type: 'string',
            description: 'Company name',
            example: 'Apple Inc.'
        ),
        new OA\Property(
            property: 'sector',
            type: 'string',
            nullable: true,
            description: 'Company sector',
            example: 'Technology'
        ),
        new OA\Property(
            property: 'industry',
            type: 'string',
            nullable: true,
            description: 'Company industry',
            example: 'Consumer Electronics'
        ),
        new OA\Property(
            property: 'market_cap',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Market capitalization',
            example: 2800000000000
        ),
        new OA\Property(
            property: 'current_price',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Current stock price',
            example: 150.25
        ),
        new OA\Property(
            property: 'price_change',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Price change from previous close',
            example: 2.50
        ),
        new OA\Property(
            property: 'price_change_percent',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Price change percentage',
            example: 1.69
        ),
        new OA\Property(
            property: 'volume',
            type: 'integer',
            nullable: true,
            description: 'Trading volume',
            example: 50000000
        ),
        new OA\Property(
            property: 'avg_volume',
            type: 'integer',
            nullable: true,
            description: 'Average trading volume',
            example: 45000000
        ),
        new OA\Property(
            property: 'day_high',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Day high price',
            example: 152.00
        ),
        new OA\Property(
            property: 'day_low',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Day low price',
            example: 148.50
        ),
        new OA\Property(
            property: 'week_52_high',
            type: 'number',
            format: 'float',
            nullable: true,
            description: '52-week high price',
            example: 180.00
        ),
        new OA\Property(
            property: 'week_52_low',
            type: 'number',
            format: 'float',
            nullable: true,
            description: '52-week low price',
            example: 120.00
        ),
        new OA\Property(
            property: 'pe_ratio',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Price-to-earnings ratio',
            example: 25.5
        ),
        new OA\Property(
            property: 'dividend_yield',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Dividend yield percentage',
            example: 0.65
        ),
        new OA\Property(
            property: 'last_updated',
            type: 'string',
            format: 'date-time',
            nullable: true,
            description: 'Last price update timestamp',
            example: '2024-01-15T16:00:00Z'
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
            example: '2024-01-15T16:00:00Z'
        ),
    ]
)]
final class TickersResourceSchema
{
    // Esta clase solo existe para definir el schema OpenAPI
}
