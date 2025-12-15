ok<?php

use App\Services\Integrations\AlphaVantage\AlphaVantageClient;
use App\Services\Integrations\AlphaVantage\Builders\StockBuilder;
use App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException;

test('client can initiate stock builder', function () {
    $client = new AlphaVantageClient(
        apiKey: 'test-api-key',
        baseUrl: 'https://www.alphavantage.co/query',
        timeout: 10
    );
    $builder = $client->stock('AAPL');
    expect($builder)->toBeInstanceOf(StockBuilder::class);
});

test('client throws exception for empty symbol', function () {
    $client = new AlphaVantageClient(
        apiKey: 'test-api-key',
        baseUrl: 'https://www.alphavantage.co/query',
        timeout: 10
    );
    $client->stock('');
})->throws(AlphaVantageApiException::class, 'The stock symbol cannot be empty.');
