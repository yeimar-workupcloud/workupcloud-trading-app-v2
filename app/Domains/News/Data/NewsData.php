<?php

declare(strict_types=1);

namespace App\Domains\News\Data;

use App\Domains\News\Models\News;
use DateTimeInterface;
use Illuminate\Support\Carbon;

final readonly class NewsData
{
    public function __construct(
        public string $id,
        public string $title,
        public ?string $summary,
        public ?string $content,
        public string $source,
        public string $source_url,
        public ?string $image_url,
        public DateTimeInterface $published_at,
        public ?string $sentiment,
        public DateTimeInterface $created_at,
        public DateTimeInterface $updated_at,
    ) {}

    public static function fromModel(News $news): self
    {
        return new self(
            id: $news->id,
            title: $news->title,
            summary: $news->summary,
            content: $news->content,
            source: $news->source,
            source_url: $news->source_url,
            image_url: $news->image_url,
            published_at: $news->published_at,
            sentiment: $news->sentiment,
            created_at: $news->created_at,
            updated_at: $news->updated_at,
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? \Illuminate\Support\Str::uuid()), // Assuming an ID can be generated if not present
            title: $data['headline'],
            summary: $data['summary'] ?? null,
            content: $data['content'] ?? $data['summary'] ?? $data['headline'], // Fallback for content
            source: $data['source'],
            source_url: $data['url'],
            image_url: $data['image'] ?? null,
            published_at: Carbon::createFromTimestamp($data['datetime']),
            sentiment: $data['sentiment'] ?? null, // Assuming Finnhub might provide sentiment
            created_at: now(),
            updated_at: now(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'content' => $this->content,
            'source' => $this->source,
            'source_url' => $this->source_url,
            'image_url' => $this->image_url,
            'published_at' => $this->published_at->toIso8601String(),
            'sentiment' => $this->sentiment,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
