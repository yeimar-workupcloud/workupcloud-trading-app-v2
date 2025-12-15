<?php

declare(strict_types=1);

use App\Services\Integrations\Finnhub\Builders\StockBuilder;
use App\Services\Integrations\Finnhub\Exceptions\FinnhubApiException;
use App\Services\Integrations\Finnhub\FinnhubClient;

test('client returns stock builder', function () {
    $client = new FinnhubClient('test-key', 'https://finnhub.io/api/v1', 10);
    expect($client->stock())->toBeInstanceOf(StockBuilder::class);
});

test('client throws exception if api key missing', function () {
    new FinnhubClient('', 'https://finnhub.io/api/v1', 10);
})->throws(FinnhubApiException::class, 'API key is not configured');
