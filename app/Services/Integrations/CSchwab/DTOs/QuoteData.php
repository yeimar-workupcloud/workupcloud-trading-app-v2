<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

/**
 * Quote data for a single symbol.
 */
final readonly class QuoteData
{
    public function __construct(
        public string $symbol,
        public AssetMainType $assetMainType,
        public Quote $quote,
        public ?Reference $reference,
        public bool $realtime,
        public int $ssid,
        public ?AssetSubType $assetSubType = null,
        public ?QuoteType $quoteType = null,
    ) {}

    /**
     * Create QuoteData from array data.
     */
    public static function fromArray(string $symbol, array $data): self
    {
        return new self(
            symbol: $symbol,
            assetMainType: AssetMainType::from($data['assetMainType']),
            quote: Quote::fromArray($data['quote']),
            reference: isset($data['reference']) && is_array($data['reference']) ? Reference::fromArray($data['reference']) : null,
            realtime: (bool) $data['realtime'],
            ssid: (int) $data['ssid'],
            assetSubType: isset($data['assetSubType']) ? AssetSubType::from($data['assetSubType']) : null,
            quoteType: isset($data['quoteType']) ? QuoteType::from($data['quoteType']) : null,
        );
    }
}
