<?php

declare(strict_types=1);

namespace App\Domains\News\Data;

final readonly class NewsImportResultData
{
    public function __construct(
        public int $processed,
        public int $created,
        public int $updated,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            processed: $data['processed'],
            created: $data['created'],
            updated: $data['updated'],
        );
    }

    public function toArray(): array
    {
        return [
            'processed' => $this->processed,
            'created' => $this->created,
            'updated' => $this->updated,
        ];
    }
}
