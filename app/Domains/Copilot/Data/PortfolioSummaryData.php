<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

final readonly class PortfolioSummaryData
{
    public function __construct(
        public int    $watchlists_count,
        public int    $total_tickers,
        /** @var array<int, array{name: string, ticker_count: int, tickers: array<string>}> */
        public array  $watchlists,
        public string $generated_at,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            watchlists_count: $data['watchlists_count'],
            total_tickers: $data['total_tickers'],
            watchlists: $data['watchlists'],
            generated_at: $data['generated_at'],
        );
    }

    public function toArray(): array
    {
        return [
            'watchlists_count' => $this->watchlists_count,
            'total_tickers' => $this->total_tickers,
            'watchlists' => $this->watchlists,
            'generated_at' => $this->generated_at,
        ];
    }
}
