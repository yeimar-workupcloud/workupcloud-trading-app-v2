<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage\Data;

final readonly class AlphaVantageQuoteData
{
    public function __construct(
        public string $symbol,
        public float $open,
        public float $high,
        public float $low,
        public float $price,
        public int $volume,
        public string $latest_trading_day,
        public float $previous_close,
        public float $change,
        public string $change_percent, // Stored as string with %
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            symbol: $data['01. symbol'],
            open: (float) $data['02. open'],
            high: (float) $data['03. high'],
            low: (float) $data['04. low'],
            price: (float) $data['05. price'],
            volume: (int) $data['06. volume'],
            latest_trading_day: $data['07. latest trading day'],
            previous_close: (float) $data['08. previous close'],
            change: (float) $data['09. change'],
            change_percent: $data['10. change percent'],
        );
    }

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'open' => $this->open,
            'high' => $this->high,
            'low' => $this->low,
            'price' => $this->price,
            'volume' => $this->volume,
            'latest_trading_day' => $this->latest_trading_day,
            'previous_close' => $this->previous_close,
            'change' => $this->change,
            'change_percent' => $this->change_percent,
        ];
    }
}
