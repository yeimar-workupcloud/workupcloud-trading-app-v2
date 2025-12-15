<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Data;

use App\Domains\Shared\Contracts\CreateDataContract;

final readonly class CreateWatchlistData implements CreateDataContract
{
    public function __construct(
        public string $name,
        public ?string $description = null,
        public bool $is_default = false,
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'is_default' => $this->is_default,
        ];
    }
}
