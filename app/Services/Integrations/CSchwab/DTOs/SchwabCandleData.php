<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

final readonly class SchwabCandleData
{
    public function __construct(
        public int $datetime,
        public float $open,
        public float $high,
        public float $low,
        public float $close,
        public int $volume,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            datetime: $data['datetime'],
            open: $data['open'],
            high: $data['high'],
            low: $data['low'],
            close: $data['close'],
            volume: $data['volume'],
        );
    }

    public function toArray(): array
    {
        return [
            'datetime' => $this->datetime,
            'open' => $this->open,
            'high' => $this->high,
            'low' => $this->low,
            'close' => $this->close,
            'volume' => $this->volume,
        ];
    }
}
