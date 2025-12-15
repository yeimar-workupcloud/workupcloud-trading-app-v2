<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Shared\Contracts\ModelDataContract;

final readonly class InsightRecommendationsData implements ModelDataContract
{
    public function __construct(
        public array $details,
        public array $key_takeaways,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            details: $data['details'] ?? [],
            key_takeaways: $data['key_takeaways'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'details' => $this->details,
            'key_takeaways' => $this->key_takeaways,
        ];
    }
}
