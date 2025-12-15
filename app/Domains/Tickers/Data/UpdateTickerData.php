<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Data;

use App\Domains\Shared\Contracts\UpdateDataContract;

final readonly class UpdateTickerData implements UpdateDataContract
{
    public function __construct(
        public ?string $symbol = null,
        public ?string $name = null,
        public ?string $exchange = null,
        public ?string $description = null,
        public ?string $sector = null,
        public ?string $industry = null,
        public ?bool $is_active = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'symbol' => $this->symbol,
            'name' => $this->name,
            'exchange' => $this->exchange,
            'description' => $this->description,
            'sector' => $this->sector,
            'industry' => $this->industry,
            'is_active' => $this->is_active,
        ], fn ($value) => $value !== null);
    }
}
