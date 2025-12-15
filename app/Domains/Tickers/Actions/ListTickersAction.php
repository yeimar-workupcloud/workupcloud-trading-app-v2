<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Actions;

use App\Domains\Tickers\Data\TickerData; // Add this use statement
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator; // Add this use statement if not already present
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

final class ListTickersAction
{
    public function execute(?Request $request = null): LengthAwarePaginator
    {
        $paginator = QueryBuilder::for(Ticker::class, $request)
            ->allowedFilters([
                AllowedFilter::partial('symbol'),
                AllowedFilter::partial('name'),
                AllowedFilter::exact('market'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::scope('quickSearch'),
            ])
            ->allowedSorts([
                AllowedSort::field('symbol'),
                AllowedSort::field('name'),
                AllowedSort::field('created_at'),
            ])
            ->jsonPaginate();

        return $paginator->through(fn (Ticker $ticker) => TickerData::fromModel($ticker));
    }
}
