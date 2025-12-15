<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Watchlists\Data\UpdateWatchlistData;
use App\Domains\Watchlists\Data\WatchlistData; // Add this use statement
use App\Domains\Watchlists\Models\Watchlist;

final class UpdateWatchlistAction
{
    public function execute(Watchlist $watchlist, UpdateWatchlistData $data): WatchlistData
    {
        $watchlist->update($data->toArray());

        return WatchlistData::fromModel($watchlist->fresh());
    }
}
