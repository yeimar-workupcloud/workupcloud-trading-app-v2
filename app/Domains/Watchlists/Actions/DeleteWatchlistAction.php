<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Watchlists\Models\Watchlist;

final class DeleteWatchlistAction
{
    public function execute(Watchlist $watchlist): void
    {
        $watchlist->delete();
    }
}
