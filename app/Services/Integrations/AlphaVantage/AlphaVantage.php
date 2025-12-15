<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage;

use App\Services\Integrations\AlphaVantage\Resources\AlphaVantageStockResource;

final class AlphaVantage
{
    private readonly string $apiKey;

    public function __construct(
        ?string $apiKey,
        private readonly string $baseUrl = 'https://www.alphavantage.co/query'
    ) {
        if (empty($apiKey)) {
            throw new \InvalidArgumentException('Alpha Vantage API key is required.');
        }

        $this->apiKey = $apiKey;
    }

    public function stock(string $symbol): AlphaVantageStockResource
    {
        return new AlphaVantageStockResource($symbol, $this->apiKey, $this->baseUrl);
    }
}
