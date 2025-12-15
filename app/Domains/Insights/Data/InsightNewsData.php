<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Shared\Contracts\ModelDataContract;

final readonly class InsightNewsData implements ModelDataContract
{
    public function __construct(
        public array $items,
        public int $count,
        public int $high_impact_count,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            items: $data['items'] ?? [],
            count: (int) ($data['count'] ?? 0),
            high_impact_count: (int) ($data['high_impact_count'] ?? 0),
        );
    }

    public function toArray(): array
    {
        return [
            'items' => $this->items,
            'count' => $this->count,
            'high_impact_count' => $this->high_impact_count,
        ];
    }
}
