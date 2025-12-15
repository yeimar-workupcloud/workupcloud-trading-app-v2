<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

final readonly class DeepAnalysisResultData
{
    public function __construct(
        public ?string $insight_id,
        public string  $symbol,
        public string  $summary,
        public ?string $recommendation,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            insight_id: $data['insight_id'] ?? null,
            symbol: $data['symbol'],
            summary: $data['summary'],
            recommendation: $data['recommendation'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'insight_id' => $this->insight_id,
            'symbol' => $this->symbol,
            'summary' => $this->summary,
            'recommendation' => $this->recommendation,
        ];
    }
}
