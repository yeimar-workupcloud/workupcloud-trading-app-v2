<?php

declare(strict_types=1);

namespace App\Domains\Insights\Actions;

use App\Domains\Insights\Data\ResultInsightData; // Add this use statement
use App\Domains\Insights\Models\Insight;
use Illuminate\Pagination\LengthAwarePaginator; // Add this use statement if not already present
use Illuminate\Support\Str;
use Spatie\QueryBuilder\QueryBuilder;

final class ListInsightsAction
{
    public function execute(?string $symbol = null): LengthAwarePaginator
    {
        $builder = QueryBuilder::for(Insight::class)
            ->allowedFilters([
                'symbol',
                'status',
                'sentiment',
                'market_sentiment',
            ])
            ->allowedSorts([
                'symbol',
                'created_at',
                'updated_at',
                'status',
            ])
            ->defaultSort('-created_at')
            ->where('status', 'completed');

        if ($symbol) {
            $builder->where('symbol', Str::upper($symbol));
        }

        $paginator = $builder->jsonPaginate();

        return $paginator->through(fn(Insight $insight) => ResultInsightData::from($insight));
    }
}
