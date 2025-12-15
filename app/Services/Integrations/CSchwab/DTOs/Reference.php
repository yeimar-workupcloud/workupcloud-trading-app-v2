<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

/**
 * Reference information for a security.
 */
final readonly class Reference
{
    public function __construct(
        public string $description,
        public string $exchange,
        public string $exchangeName,
        public ?string $cusip = null,
        public ?bool $isHardToBorrow = null,
        public ?bool $isShortable = null,
        public ?int $htbQuantity = null,
        public ?float $htbRate = null,
        public ?string $otcMarketTier = null,
        public ?bool $isTradable = null,
    ) {}

    /**
     * Create Reference from array data.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            description: $data['description'],
            exchange: $data['exchange'],
            exchangeName: $data['exchangeName'],
            cusip: $data['cusip'] ?? null,
            isHardToBorrow: isset($data['isHardToBorrow']) ? (bool) $data['isHardToBorrow'] : null,
            isShortable: isset($data['isShortable']) ? (bool) $data['isShortable'] : null,
            htbQuantity: isset($data['htbQuantity']) ? (int) $data['htbQuantity'] : null,
            htbRate: isset($data['htbRate']) ? (float) $data['htbRate'] : null,
            otcMarketTier: $data['otcMarketTier'] ?? null,
            isTradable: isset($data['isTradable']) ? (bool) $data['isTradable'] : null,
        );
    }
}
