<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Data;

final readonly class TickerSummaryData
{
    public function __construct(
        public string $symbol,
        public string $summary,
        public string $time_range,
        public string $generated_at,
        public string $model,
        public bool $include_news,
        public int $max_length,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            symbol: $data['symbol'],
            summary: $data['summary'],
            time_range: $data['time_range'],
            generated_at: $data['generated_at'],
            model: $data['model'],
            include_news: $data['include_news'],
            max_length: $data['max_length'],
        );
    }

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'summary' => $this->summary,
            'time_range' => $this->time_range,
            'generated_at' => $this->generated_at,
            'model' => $this->model,
            'include_news' => $this->include_news,
            'max_length' => $this->max_length,
        ];
    }
}
