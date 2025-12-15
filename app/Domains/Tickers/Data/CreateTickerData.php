<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Data;

use App\Domains\Shared\Contracts\CreateDataContract;

final readonly class CreateTickerData implements CreateDataContract
{
    public function __construct(
        public string $symbol,
        public string $name,
        public ?string $description = null,
        public ?string $sector = null,
        public ?string $industry = null,
        public ?string $exchange = null,
    ) {}

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'name' => $this->name,
            'description' => $this->description,
            'sector' => $this->sector,
            'industry' => $this->industry,
            'exchange' => $this->exchange,
        ];
    }
}
