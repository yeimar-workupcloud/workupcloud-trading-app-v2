<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Data;

final readonly class FinnhubQuoteData
{
    public function __construct(
        public float $current_price, // c
        public float $high_price, // h
        public float $low_price, // l
        public float $open_price, // o
        public float $previous_close_price, // pc
        public int $timestamp, // t
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            current_price: $data['c'],
            high_price: $data['h'],
            low_price: $data['l'],
            open_price: $data['o'],
            previous_close_price: $data['pc'],
            timestamp: $data['t'],
        );
    }

    public function toArray(): array
    {
        return [
            'c' => $this->current_price,
            'h' => $this->high_price,
            'l' => $this->low_price,
            'o' => $this->open_price,
            'pc' => $this->previous_close_price,
            't' => $this->timestamp,
        ];
    }
}
