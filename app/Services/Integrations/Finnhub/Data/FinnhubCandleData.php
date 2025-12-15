<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Data;

final readonly class FinnhubCandleData
{
    public function __construct(
        public float $close,
        public float $high,
        public float $low,
        public float $open,
        public int $timestamp,
        public int $volume,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            close: $data['c'],
            high: $data['h'],
            low: $data['l'],
            open: $data['o'],
            timestamp: $data['t'],
            volume: $data['v'],
        );
    }

    public function toArray(): array
    {
        return [
            'c' => $this->close,
            'h' => $this->high,
            'l' => $this->low,
            'o' => $this->open,
            't' => $this->timestamp,
            'v' => $this->volume,
        ];
    }
}
