<?php

declare(strict_types=1);

namespace App\Domains\News\Docs;

use OpenApi\Attributes as OA;

/**
 * Schema para NewsResource
 */
#[OA\Schema(
    schema: 'NewsResource',
    title: 'News Resource',
    description: 'News article resource representation',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'id',
            type: 'string',
            format: 'uuid',
            description: 'Unique identifier for the news article',
            example: '123e4567-e89b-12d3-a456-426614174000'
        ),
        new OA\Property(
            property: 'title',
            type: 'string',
            description: 'News article title',
            example: 'Apple Reports Strong Q4 Earnings'
        ),
        new OA\Property(
            property: 'content',
            type: 'string',
            description: 'Full news article content',
            example: 'Apple Inc. reported strong fourth-quarter earnings...'
        ),
        new OA\Property(
            property: 'summary',
            type: 'string',
            nullable: true,
            description: 'Brief summary of the article',
            example: 'Apple beats earnings expectations with strong iPhone sales'
        ),
        new OA\Property(
            property: 'url',
            type: 'string',
            format: 'url',
            description: 'Original article URL',
            example: 'https://example.com/news/apple-earnings'
        ),
        new OA\Property(
            property: 'source',
            type: 'string',
            description: 'News source name',
            example: 'Reuters'
        ),
        new OA\Property(
            property: 'published_at',
            type: 'string',
            format: 'date-time',
            description: 'Article publication date',
            example: '2024-01-15T10:30:00Z'
        ),
        new OA\Property(
            property: 'tickers',
            type: 'array',
            items: new OA\Items(type: 'string'),
            description: 'Associated ticker symbols',
            example: ['AAPL', 'NASDAQ']
        ),
        new OA\Property(
            property: 'sentiment',
            type: 'string',
            nullable: true,
            enum: ['positive', 'negative', 'neutral'],
            description: 'Article sentiment analysis',
            example: 'positive'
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
            example: '2024-01-15T10:35:00Z'
        ),
    ]
)]
final class NewsResourceSchema
{
    // Esta clase solo existe para definir el schema OpenAPI
}
