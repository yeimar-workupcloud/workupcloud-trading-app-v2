<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Shared\Contracts\UpdateDataContract;

final readonly class UpdateInsightData implements UpdateDataContract
{
    public function __construct(
        public ?string $title = null,
        public ?string $body = null,
        public ?string $sentiment = null,
        public ?bool $is_pinned = null,
        public ?string $published_at = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'title' => $this->title,
            'body' => $this->body,
            'sentiment' => $this->sentiment,
            'is_pinned' => $this->is_pinned,
            'published_at' => $this->published_at,
        ], fn($value) => $value !== null);
    }
}
