<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Shared\Contracts\ModelDataContract;
use App\Domains\Watchlists\Models\WatchlistTicker;
use Carbon\Carbon;

final readonly class AddTickerToWatchlistResultData implements ModelDataContract
{
    public function __construct(
        public string $id,
        public string $watchlist_id,
        public string $ticker_id,
        public string $symbol,
        public ?float $target_price,
        public ?string $notes,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
    ) {}

    public static function from(WatchlistTicker $watchlistTicker): self
    {
        return new self(
            id: $watchlistTicker->id,
            watchlist_id: $watchlistTicker->watchlist_id,
            ticker_id: $watchlistTicker->ticker_id,
            symbol: $watchlistTicker->symbol,
            target_price: $watchlistTicker->target_price !== null ? (float) $watchlistTicker->target_price : null,
            notes: $watchlistTicker->notes,
            created_at: $watchlistTicker->created_at,
            updated_at: $watchlistTicker->updated_at,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'watchlist_id' => $this->watchlist_id,
            'ticker_id' => $this->ticker_id,
            'symbol' => $this->symbol,
            'target_price' => $this->target_price,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
