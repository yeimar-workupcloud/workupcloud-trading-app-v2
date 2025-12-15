<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub;

use App\Services\Integrations\Finnhub\Resources\FinnhubStockResource;

final class Finnhub
{
    public function __construct(
        private readonly FinnhubClient $client
    ) {}

    public function stock(string $symbol): FinnhubStockResource
    {
        return new FinnhubStockResource($this->client->stock(), $symbol);
    }
}
