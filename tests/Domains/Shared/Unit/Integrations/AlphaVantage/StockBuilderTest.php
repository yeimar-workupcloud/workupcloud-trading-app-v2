<?php

declare(strict_types=1);

use App\Services\Integrations\AlphaVantage\AlphaVantageClient;
use App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException;
use Illuminate\Support\Facades\Http;

test('stock builder can fetch global quote', function () {
    Http::fake([
        'https://www.alphavantage.co/query*' => Http::response([
            'Global Quote' => [
                '01. symbol' => 'AAPL',
                '05. price' => '150.00',
            ],
        ]),
    ]);

    $client = new AlphaVantageClient(
        apiKey: 'test-api-key',
        baseUrl: 'https://www.alphavantage.co/query',
        timeout: 10
    );

    $quote = $client->stock('AAPL')->quote();

    expect($quote)->toBeArray();
    expect($quote['01. symbol'])->toBe('AAPL');
    expect($quote['05. price'])->toBe('150.00');

    Http::assertSent(function ($request) {
        $url = $request->url();

        return str_contains($url, 'https://www.alphavantage.co/query') &&
               str_contains($url, 'function=GLOBAL_QUOTE') &&
               str_contains($url, 'symbol=AAPL') &&
               str_contains($url, 'apikey=test-api-key');
    });
});

test('stock builder handles api errors', function () {
    Http::fake([
        'https://www.alphavantage.co/query*' => Http::response([
            'Error Message' => 'Invalid API call',
        ]),
    ]);

    $client = new AlphaVantageClient(
        apiKey: 'test-api-key',
        baseUrl: 'https://www.alphavantage.co/query',
        timeout: 10
    );

    $client->stock('INVALID')->quote();
})->throws(AlphaVantageApiException::class, 'Invalid API call');

test('stock builder handles rate limit', function () {
    Http::fake([
        'https://www.alphavantage.co/query*' => Http::response([
            'Note' => 'Thank you for using Alpha Vantage! Our standard API call frequency is 5 calls per minute and 500 calls per day. Please visit https://www.alphavantage.co/premium/ if you would like to target a higher API call frequency. rate limit',
        ]),
    ]);

    $client = new AlphaVantageClient(
        apiKey: 'test-api-key',
        baseUrl: 'https://www.alphavantage.co/query',
        timeout: 10
    );

    $client->stock('AAPL')->quote();
})->throws(AlphaVantageApiException::class, 'Rate limit exceeded');

test('stock builder can fetch intraday data', function () {
    Http::fake([
        'https://www.alphavantage.co/query*' => Http::response([
            'Time Series (5min)' => [],
        ]),
    ]);

    $client = new AlphaVantageClient(
        apiKey: 'test-api-key',
        baseUrl: 'https://www.alphavantage.co/query',
        timeout: 10
    );

    $data = $client->stock('AAPL')->intraday('5min');

    expect($data)->toBeArray();
    expect($data)->toHaveKey('Time Series (5min)');
});

test('stock builder can fetch daily data', function () {
    Http::fake([
        'https://www.alphavantage.co/query*' => Http::response([
            'Time Series (Daily)' => [],
        ]),
    ]);

    $client = new AlphaVantageClient(
        apiKey: 'test-api-key',
        baseUrl: 'https://www.alphavantage.co/query',
        timeout: 10
    );

    $data = $client->stock('AAPL')->daily('compact');

    expect($data)->toBeArray();
    expect($data)->toHaveKey('Time Series (Daily)');
});
