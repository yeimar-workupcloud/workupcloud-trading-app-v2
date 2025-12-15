<?php

declare(strict_types=1);

use App\Services\Integrations\Finnhub\Builders\StockBuilder;
use App\Services\Integrations\Finnhub\Exceptions\FinnhubApiException;
use Illuminate\Support\Facades\Http;

test('can fetch quote', function () {
    Http::fake([
        'https://finnhub.io/api/v1/quote*' => Http::response(['c' => 150.00]),
    ]);

    $pendingRequest = Http::baseUrl('https://finnhub.io/api/v1');
    $builder = new StockBuilder($pendingRequest);

    $quote = $builder->getQuote('AAPL');

    expect($quote)->toBeArray()
        ->and($quote)->toHaveKey('c')
        ->and((float) $quote['c'])->toBe(150.0);

    Http::assertSent(function ($request) {
        $url = $request->url();
        $parsedUrl = parse_url($url);
        parse_str($parsedUrl['query'] ?? '', $params);

        return str_contains($url, 'https://finnhub.io/api/v1/quote') &&
               isset($params['symbol']) && $params['symbol'] === 'AAPL';
    });
});

test('can fetch candles', function () {
    Http::fake([
        'https://finnhub.io/api/v1/stock/candle*' => Http::response(['c' => [100, 101]]),
    ]);

    $pendingRequest = Http::baseUrl('https://finnhub.io/api/v1');
    $builder = new StockBuilder($pendingRequest);

    $candles = $builder->getCandles('AAPL', 'D', now()->subDay(), now());

    expect($candles)->toHaveKey('c');
});

test('returns empty array when no data for candles', function () {
    Http::fake([
        'https://finnhub.io/api/v1/stock/candle*' => Http::response(['s' => 'no_data']),
    ]);

    $pendingRequest = Http::baseUrl('https://finnhub.io/api/v1');
    $builder = new StockBuilder($pendingRequest);

    $candles = $builder->getCandles('AAPL', 'D', now()->subDay(), now());

    expect($candles)->toBe([]);
});

test('can fetch company news', function () {
    Http::fake([
        'https://finnhub.io/api/v1/company-news*' => Http::response([['headline' => 'News 1']]),
    ]);

    $pendingRequest = Http::baseUrl('https://finnhub.io/api/v1');
    $builder = new StockBuilder($pendingRequest);

    $news = $builder->getCompanyNews('AAPL', now()->subDay(), now());

    expect($news)->toHaveCount(1);
});

test('handles api error', function () {
    Http::fake([
        'https://finnhub.io/api/v1/quote*' => Http::response(['error' => 'Invalid symbol']),
    ]);

    $pendingRequest = Http::baseUrl('https://finnhub.io/api/v1');
    $builder = new StockBuilder($pendingRequest);

    $builder->getQuote('INVALID');
})->throws(FinnhubApiException::class, 'Invalid symbol');
