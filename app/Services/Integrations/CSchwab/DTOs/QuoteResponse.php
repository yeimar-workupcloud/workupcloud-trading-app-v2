<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

/**
 * Complete response from the quotes API endpoint.
 */
final readonly class QuoteResponse
{
    /**
     * @param  array<string, QuoteData>  $quotes
     */
    public function __construct(
        public array $quotes,
        public ?QuoteErrors $errors = null
    ) {}

    /**
     * Create QuoteResponse from array data.
     */
    public static function fromArray(array $data): self
    {
        $quotes = [];
        $errors = null;

        foreach ($data as $key => $value) {
            if ($key === 'errors') {
                $errors = QuoteErrors::fromArray($value);

                continue;
            }

            // Validate that we have the required fields for a quote
            if (is_array($value) && isset($value['symbol'], $value['assetMainType'], $value['quote'])) {
                $quotes[$key] = QuoteData::fromArray($key, $value);
            }
        }

        return new self(
            quotes: $quotes,
            errors: $errors
        );
    }

    /**
     * Get quote data for a specific symbol.
     */
    public function getQuote(string $symbol): ?QuoteData
    {
        return $this->quotes[$symbol] ?? null;
    }

    /**
     * Check if there are any errors.
     */
    public function hasErrors(): bool
    {
        return $this->errors !== null && count($this->errors->invalidSymbols) > 0;
    }

    /**
     * Get all invalid symbols.
     *
     * @return array<string>
     */
    public function getInvalidSymbols(): array
    {
        return $this->errors?->invalidSymbols ?? [];
    }
}
