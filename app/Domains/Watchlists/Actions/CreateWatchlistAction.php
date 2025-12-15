<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Identity\User\Models\User;
use App\Domains\Watchlists\Data\CreateWatchlistData;
use App\Domains\Watchlists\Data\WatchlistData; // Add this use statement
use App\Domains\Watchlists\Models\Watchlist;

final class CreateWatchlistAction
{
    public function execute(CreateWatchlistData $data, User $user): WatchlistData
    {
        $watchlist = Watchlist::create([
            'user_id' => $user->id,
            'name' => $data->name,
            'description' => $data->description,
            'is_default' => $data->is_default ?? false,
        ]);

        return WatchlistData::fromModel($watchlist);
    }
}
