<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Data;

use App\Domains\Tickers\Models\TickerPrice;
use DateTimeInterface;

final readonly class TickerPriceData
{
    public function __construct(
        public string $id,
        public string $ticker_id,
        public DateTimeInterface $price_date,
        public float $open,
        public float $high,
        public float $low,
        public float $close,
        public int $volume,
        public string $resolution,
        public DateTimeInterface $created_at,
        public DateTimeInterface $updated_at,
    ) {}

    public static function fromModel(TickerPrice $tickerPrice): self
    {
        return new self(
            id: $tickerPrice->id,
            ticker_id: $tickerPrice->ticker_id,
            price_date: $tickerPrice->price_date,
            open: (float) $tickerPrice->open,
            high: (float) $tickerPrice->high,
            low: (float) $tickerPrice->low,
            close: (float) $tickerPrice->close,
            volume: (int) $tickerPrice->volume,
            resolution: $tickerPrice->resolution,
            created_at: $tickerPrice->created_at,
            updated_at: $tickerPrice->updated_at,
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            ticker_id: $data['ticker_id'],
            price_date: new \DateTimeImmutable($data['price_date']),
            open: $data['open'],
            high: $data['high'],
            low: $data['low'],
            close: $data['close'],
            volume: $data['volume'],
            resolution: $data['resolution'],
            created_at: new \DateTimeImmutable($data['created_at']),
            updated_at: new \DateTimeImmutable($data['updated_at']),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'ticker_id' => $this->ticker_id,
            'price_date' => $this->price_date->format('Y-m-d H:i:s'),
            'open' => $this->open,
            'high' => $this->high,
            'low' => $this->low,
            'close' => $this->close,
            'volume' => $this->volume,
            'resolution' => $this->resolution,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
