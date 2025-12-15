<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Watchlists\Data\WatchlistTickerData; // Add this use statement
use App\Domains\Watchlists\Models\Watchlist;
use App\Domains\Watchlists\Models\WatchlistTicker; // Add this use statement
use Illuminate\Pagination\LengthAwarePaginator; // Add this use statement if not already present
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ListWatchlistTickersAction
{
    public function execute(Watchlist $watchlist): LengthAwarePaginator
    {
        $paginator = QueryBuilder::for($watchlist->watchTickers())
            ->allowedFilters([
                'symbol',
                AllowedFilter::exact('ticker_id'),
                AllowedFilter::exact('watchlist_id'),
            ])
            ->allowedSorts([
                'symbol',
                'created_at',
                'updated_at',
                'target_price',
            ])
            ->allowedIncludes([
                'ticker',
                'watchlist',
            ])
            ->defaultSort('-created_at')
            ->with('ticker')
            ->jsonPaginate();

        return $paginator->through(fn (WatchlistTicker $watchlistTicker) => WatchlistTickerData::fromModel($watchlistTicker));
    }
}
