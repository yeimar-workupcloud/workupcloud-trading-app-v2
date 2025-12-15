<?php

declare(strict_types=1);

namespace App\Domains\News\Data;

final readonly class IngestNewsData
{
    /**
     * @param  array<IngestNewsItemData>  $items
     */
    public function __construct(
        public array $items,
        public ?string $batch_id = null,
    ) {}

    public static function fromRequest(array $payload): self
    {
        $items = array_map(
            fn (array $item) => IngestNewsItemData::fromArray($item),
            $payload['items'] ?? []
        );

        return new self(
            items: $items,
            batch_id: $payload['batch_id'] ?? null
        );
    }
}
