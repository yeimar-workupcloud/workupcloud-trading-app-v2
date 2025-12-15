<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Shared\Contracts\ModelDataContract;
use App\Domains\Watchlists\Models\Watchlist;

// Add this use statement

final readonly class WatchlistData implements ModelDataContract
{
    public function __construct(
        public string                      $id,
        public string                      $name,
        public ?string                     $description,
        public bool                        $is_default,
        public string                      $user_id,

        public ?int                        $tickers_count = null,
        public ?\Illuminate\Support\Carbon $created_at = null,
        public ?\Illuminate\Support\Carbon $updated_at = null,
    )
    {
    }

    public static function fromModel(Watchlist $watchlist): self
    {
        return new self(
            id: $watchlist->id,
            name: $watchlist->name,
            description: $watchlist->description,
            is_default: (bool)$watchlist->is_default,
            user_id: $watchlist->user_id,
            tickers_count: $watchlist->tickers_count ?? null,
            created_at: $watchlist->created_at,
            updated_at: $watchlist->updated_at,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'is_default' => $this->is_default,
            'user_id' => $this->user_id,
            'tickers_count' => $this->tickers_count,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
