<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

use Illuminate\Support\Collection;

final readonly class SchwabOptionChainData
{
    /**
     * @param  Collection<int, array<string, mixed>>  $callExpDateMap
     * @param  Collection<int, array<string, mixed>>  $putExpDateMap
     */
    public function __construct(
        public string $symbol,
        public string $status,
        public Collection $callExpDateMap,
        public Collection $putExpDateMap,
        public ?string $underlyingPrice = null,
        public ?string $strategy = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $callExpDateMap = new Collection($data['callExpDateMap'] ?? []);
        $putExpDateMap = new Collection($data['putExpDateMap'] ?? []);

        return new self(
            symbol: $data['symbol'] ?? '',
            status: $data['status'] ?? 'SUCCESS',
            callExpDateMap: $callExpDateMap,
            putExpDateMap: $putExpDateMap,
            underlyingPrice: $data['underlyingPrice'] ?? null,
            strategy: $data['strategy'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'status' => $this->status,
            'callExpDateMap' => $this->callExpDateMap->toArray(),
            'putExpDateMap' => $this->putExpDateMap->toArray(),
            'underlyingPrice' => $this->underlyingPrice,
            'strategy' => $this->strategy,
        ];
    }
}
