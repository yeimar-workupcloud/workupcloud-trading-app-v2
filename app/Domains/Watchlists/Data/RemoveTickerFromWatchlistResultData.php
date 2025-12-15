<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Shared\Contracts\ModelDataContract;

final readonly class RemoveTickerFromWatchlistResultData implements ModelDataContract
{
    public function __construct(
        public bool $success,
        public string $removed_ticker_id,
        public string $watchlist_id,
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'removed_ticker_id' => $this->removed_ticker_id,
            'watchlist_id' => $this->watchlist_id,
        ];
    }
}
