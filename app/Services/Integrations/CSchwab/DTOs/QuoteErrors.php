<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

/**
 * Errors from the quote API response.
 */
final readonly class QuoteErrors
{
    /**
     * @param  array<string>  $invalidSymbols
     */
    public function __construct(
        public array $invalidSymbols = []
    ) {}

    /**
     * Create QuoteErrors from array data.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            invalidSymbols: $data['invalidSymbols'] ?? []
        );
    }
}
