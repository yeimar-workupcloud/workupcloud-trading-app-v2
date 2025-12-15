<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

use Illuminate\Support\Collection;

final readonly class SchwabPriceHistoryData
{
    /**
     * @param  Collection<int, SchwabCandleData>  $candles
     */
    public function __construct(
        public string $symbol,
        public Collection $candles,
    ) {}

    public static function fromArray(array $data): self
    {
        $candles = new Collection;
        foreach ($data['candles'] ?? [] as $candleData) {
            $candles->add(SchwabCandleData::fromArray($candleData));
        }

        return new self(
            symbol: $data['symbol'] ?? '', // Assuming symbol might be part of response
            candles: $candles,
        );
    }

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'candles' => $this->candles->map(fn (SchwabCandleData $candle) => $candle->toArray())->toArray(),
        ];
    }
}
