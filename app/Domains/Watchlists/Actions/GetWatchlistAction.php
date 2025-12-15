<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Watchlists\Data\WatchlistData; // Add this use statement
use App\Domains\Watchlists\Models\Watchlist;
use Spatie\QueryBuilder\QueryBuilder;

final class GetWatchlistAction
{
    public function execute(string $watchlistId): WatchlistData
    {
        $watchlist = QueryBuilder::for(Watchlist::class)
            ->where('id', $watchlistId)
            ->allowedIncludes([
                'tickers',
                'user',
                'tickers.news',
            ])
            ->firstOrFail();

        return WatchlistData::fromModel($watchlist);
    }
}
