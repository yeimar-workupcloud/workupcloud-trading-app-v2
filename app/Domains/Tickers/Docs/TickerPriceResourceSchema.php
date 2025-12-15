<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Docs;

use OpenApi\Attributes as OA;

/**
 * Schema para TickerPriceResource
 */
#[OA\Schema(
    schema: 'TickerPriceResource',
    title: 'Ticker Price Resource',
    description: 'Historical ticker price data',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'date',
            type: 'string',
            format: 'date-time',
            description: 'Price date',
            example: '2024-01-15T16:00:00Z'
        ),
        new OA\Property(
            property: 'open',
            type: 'number',
            format: 'float',
            description: 'Opening price',
            example: 148.50
        ),
        new OA\Property(
            property: 'high',
            type: 'number',
            format: 'float',
            description: 'High price',
            example: 152.00
        ),
        new OA\Property(
            property: 'low',
            type: 'number',
            format: 'float',
            description: 'Low price',
            example: 147.75
        ),
        new OA\Property(
            property: 'close',
            type: 'number',
            format: 'float',
            description: 'Closing price',
            example: 150.25
        ),
        new OA\Property(
            property: 'volume',
            type: 'integer',
            description: 'Trading volume',
            example: 50000000
        ),
        new OA\Property(
            property: 'adjusted_close',
            type: 'number',
            format: 'float',
            nullable: true,
            description: 'Adjusted closing price',
            example: 150.25
        ),
    ]
)]
final class TickerPriceResourceSchema
{
    // Esta clase solo existe para definir el schema OpenAPI
}
