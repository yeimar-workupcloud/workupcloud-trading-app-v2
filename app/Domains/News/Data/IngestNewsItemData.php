<?php

declare(strict_types=1);

namespace App\Domains\News\Data;

final readonly class IngestNewsItemData
{
    public function __construct(
        public string $title,
        public string $url,
        public string $source,
        public string $published_at,
        public array $tickers = [],
        public ?string $summary = null,
        public ?string $author = null,
        public ?string $image_url = null,
        public ?float $sentiment_score = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            url: $data['url'],
            source: $data['source'],
            published_at: $data['published_at'],
            tickers: $data['tickers'] ?? [],
            summary: $data['summary'] ?? null,
            author: $data['author'] ?? null,
            image_url: $data['image_url'] ?? null,
            sentiment_score: isset($data['sentiment_score']) ? (float) $data['sentiment_score'] : null,
        );
    }
}
