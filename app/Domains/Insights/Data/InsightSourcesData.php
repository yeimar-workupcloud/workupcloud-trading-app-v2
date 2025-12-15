<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Shared\Contracts\ModelDataContract;

final readonly class InsightSourcesData implements ModelDataContract
{
    public function __construct(
        public array $citations,
        public array $search_results,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            citations: $data['citations'] ?? [],
            search_results: $data['search_results'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'citations' => $this->citations,
            'search_results' => $this->search_results,
        ];
    }
}
