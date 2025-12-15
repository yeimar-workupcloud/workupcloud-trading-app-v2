<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Watchlists\Data\WatchlistData; // Add this use statement
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Pagination\LengthAwarePaginator; // Add this use statement if not already present
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

final class ListWatchlistsAction
{
    public function execute(?string $userId = null): LengthAwarePaginator
    {
        $query = Watchlist::query();

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $paginator = QueryBuilder::for($query)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::partial('description'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::scope('created_after'),
                AllowedFilter::scope('created_before'),
            ])
            ->allowedSorts([
                'name',
                'created_at',
                'updated_at',
                AllowedSort::field('tickers_count', 'tickers_count'),
            ])
            ->allowedIncludes([
                'tickers',
                'user',
                'tickers.news',
            ])
            ->defaultSort('-created_at')
            ->withCount('tickers')
            ->jsonPaginate();

        return $paginator->through(fn (Watchlist $watchlist) => WatchlistData::fromModel($watchlist));
    }
}
