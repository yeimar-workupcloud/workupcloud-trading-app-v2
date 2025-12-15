<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Shared\Contracts\CreateDataContract;
use App\Domains\Watchlists\Models\Watchlist;

final readonly class RemoveTickerFromWatchlistData implements CreateDataContract
{
    public function __construct(
        public Watchlist $watchlist,
        public string $ticker_id,
    ) {}

    public function toArray(): array
    {
        return [
            'watchlist_id' => $this->watchlist->id,
            'ticker_id' => $this->ticker_id,
        ];
    }
}
