<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Shared\Contracts\ModelDataContract;

final readonly class InsightSummaryData implements ModelDataContract
{
    public function __construct(
        public string $overview,
        public array $sentiment, // ['value' => string, 'confidence' => string]
        public array $key_drivers,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            overview: $data['overview'] ?? '',
            sentiment: [
                'value' => $data['sentiment']['value'] ?? 'neutral',
                'confidence' => $data['sentiment']['confidence'] ?? 'low',
            ],
            key_drivers: $data['key_drivers'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'overview' => $this->overview,
            'sentiment' => $this->sentiment,
            'key_drivers' => $this->key_drivers,
        ];
    }
}
