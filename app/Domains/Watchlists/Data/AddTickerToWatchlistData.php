<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Contracts\CreateDataContract;
use App\Domains\Watchlists\Models\Watchlist;

final readonly class AddTickerToWatchlistData implements CreateDataContract
{
    public function __construct(
        public Watchlist $watchlist,
        public string $symbol,
        public ?string $name = null,
        public ?User $user = null,
    ) {}

    public function toArray(): array
    {
        return [
            'watchlist_id' => $this->watchlist->id,
            'symbol' => $this->symbol,
            'target_price' => $this->target_price,
            'notes' => $this->notes,
        ];
    }
}
