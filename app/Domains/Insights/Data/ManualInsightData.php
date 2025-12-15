<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Shared\Contracts\CreateDataContract;

final readonly class ManualInsightData implements CreateDataContract
{
    public function __construct(
        public string $title,
        public string $body,
        public string $type,
        public ?string $sentiment = null,
        public bool $is_pinned = false,
        public ?string $published_at = null,
    ) {}

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'type' => $this->type,
            'sentiment' => $this->sentiment,
            'is_pinned' => $this->is_pinned,
            'published_at' => $this->published_at,
        ];
    }
}
