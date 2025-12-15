<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Shared\Contracts\ModelDataContract;

final readonly class InsightAnalysisData implements ModelDataContract
{
    public function __construct(
        public array $sentiment, // ['value' => string, 'trend' => string]
        public array $trends,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            sentiment: [
                'value' => $data['sentiment']['value'] ?? 'neutral',
                'trend' => $data['sentiment']['trend'] ?? 'neutral',
            ],
            trends: $data['trends'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'sentiment' => $this->sentiment,
            'trends' => $this->trends,
        ];
    }
}
