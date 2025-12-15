<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

final readonly class MarketScanResultData
{
    public function __construct(
        public string $scan_type,
        public string $sector,
        public int    $results_count,
        /** @var array<int, array{symbol: string, name: ?string, price: ?float, change_percent: float}> */
        public array  $top_tickers,
        public string $scanned_at,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            scan_type: $data['scan_type'],
            sector: $data['sector'],
            results_count: $data['results_count'],
            top_tickers: $data['top_tickers'],
            scanned_at: $data['scanned_at'],
        );
    }

    public function toArray(): array
    {
        return [
            'scan_type' => $this->scan_type,
            'sector' => $this->sector,
            'results_count' => $this->results_count,
            'top_tickers' => $this->top_tickers,
            'scanned_at' => $this->scanned_at,
        ];
    }
}
