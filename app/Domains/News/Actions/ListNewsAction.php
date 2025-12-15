<?php

declare(strict_types=1);

namespace App\Domains\News\Actions;

use App\Domains\News\Data\NewsData; // Add this use statement
use App\Domains\News\Models\News;
use Illuminate\Pagination\LengthAwarePaginator; // Add this use statement if not already present
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ListNewsAction
{
    public function execute(): LengthAwarePaginator
    {
        $paginator = QueryBuilder::for(News::class)
            ->allowedFilters([
                // Basic attribute filters
                'title',
                'source_name',
                'source_domain',
                'category',
                'language',
                'is_read',
                'is_important',

                // Relationship filters
                AllowedFilter::exact('ticker_id'),
                AllowedFilter::exact('ticker.symbol', 'ticker.symbol'),

                // Scope filters
                AllowedFilter::scope('recent'),

                // Date range filters
                AllowedFilter::scope('published_after'),
                AllowedFilter::scope('published_before'),
            ])
            ->allowedSorts([
                'published_at',
                'fetched_at',
                'sentiment_score',
                'relevance_score',
                'title',
                'source_name',
                'created_at',
            ])
            ->allowedFields([
                'id',
                'ticker_id',
                'external_id',
                'title',
                'summary',
                'content',
                'source_name',
                'source_domain',
                'author',
                'url',
                'image_url',
                'language',
                'sentiment_score',
                'sentiment_magnitude',
                'relevance_score',
                'category',
                'tags',
                'published_at',
                'fetched_at',
                'is_read',
                'is_important',
                'created_at',
                'updated_at',
            ])
            ->allowedIncludes([
                'ticker',
            ])
            ->defaultSort('-published_at')
            ->jsonPaginate();

        return $paginator->through(fn (News $news) => NewsData::fromModel($news));
    }
}
