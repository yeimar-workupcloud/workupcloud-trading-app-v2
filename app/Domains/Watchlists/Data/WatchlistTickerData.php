<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Tickers\Data\TickerData;
use App\Domains\Watchlists\Models\WatchlistTicker;
use DateTimeInterface;

final readonly class WatchlistTickerData
{
    public function __construct(
        public string $id,
        public string $watchlist_id,
        public string $ticker_id,
        public string $symbol,
        public DateTimeInterface $created_at,
        public DateTimeInterface $updated_at,
        public ?TickerData $ticker = null,
    ) {}

    public static function fromModel(WatchlistTicker $watchlistTicker): self
    {
        return new self(
            id: $watchlistTicker->id,
            watchlist_id: $watchlistTicker->watchlist_id,
            ticker_id: $watchlistTicker->ticker_id,
            symbol: $watchlistTicker->symbol,
            created_at: $watchlistTicker->created_at,
            updated_at: $watchlistTicker->updated_at,
            ticker: $watchlistTicker->relationLoaded('ticker')
                ? TickerData::fromModel($watchlistTicker->ticker)
                : null,
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            watchlist_id: $data['watchlist_id'],
            ticker_id: $data['ticker_id'],
            symbol: $data['symbol'],
            created_at: new \DateTimeImmutable($data['created_at']),
            updated_at: new \DateTimeImmutable($data['updated_at']),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'watchlist_id' => $this->watchlist_id,
            'ticker_id' => $this->ticker_id,
            'symbol' => $this->symbol,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
            'ticker' => $this->ticker?->toArray(),
        ];
    }
}
