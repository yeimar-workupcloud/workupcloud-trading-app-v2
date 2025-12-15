<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

use Illuminate\Support\Collection;

final readonly class SchwabExpirationChainData
{
    /**
     * @param  Collection<int, string>  $expirationDates
     */
    public function __construct(
        public string $symbol,
        public Collection $expirationDates,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            symbol: $data['symbol'] ?? '',
            expirationDates: new Collection($data['expirationDates'] ?? []),
        );
    }

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'expirationDates' => $this->expirationDates->toArray(),
        ];
    }
}
