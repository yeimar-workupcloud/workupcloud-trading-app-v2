<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Shared\Contracts\UpdateDataContract;

final readonly class UpdateWatchlistData implements UpdateDataContract
{
    public function __construct(
        public ?string $name = null,
        public ?string $description = null,
        public ?bool $is_default = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'description' => $this->description,
            'is_default' => $this->is_default,
        ], static fn ($value) => ! is_null($value));
    }
}
