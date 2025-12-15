<?php

declare(strict_types=1);

namespace App\Domains\Insights\Docs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'InsightResource',
    title: 'Insight Resource',
    description: 'Insight resource representation',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '550e8400-e29b-41d4-a716-446655440000'),
        new OA\Property(property: 'title', type: 'string', example: 'Market Analysis for AAPL'),
        new OA\Property(property: 'content', type: 'string', example: 'Detailed analysis of Apple stock performance...'),
        new OA\Property(property: 'type', type: 'string', enum: ['manual', 'generated'], example: 'generated'),
        new OA\Property(property: 'ticker_symbol', type: 'string', nullable: true, example: 'AAPL'),
        new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published', 'archived'], example: 'published'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-12-03T10:00:00Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-12-03T10:30:00Z'),
    ],
    type: 'object'
)]
final class InsightsResourceSchema
{
    // This class serves as a container for the schema definition above
}
