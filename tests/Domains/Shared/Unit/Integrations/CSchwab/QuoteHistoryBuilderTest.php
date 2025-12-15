<?php

declare(strict_types=1);

use App\Services\Integrations\CSchwab\Builders\QuoteHistoryBuilder;
use App\Services\Integrations\CSchwab\DTOs\QuoteResponse;
use Illuminate\Support\Facades\Http;

test('can fetch quotes', function () {
    Http::fake([
        'https://api.schwab.com/quotes*' => Http::response([
            'AAPL' => [
                'symbol' => 'AAPL',
                'assetMainType' => 'EQUITY',
                'realtime' => true,
                'ssid' => 123,
                'quote' => [
                    'lastPrice' => 150.0,
                    'closePrice' => 149.0,
                    'netChange' => 1.0,
                    'netPercentChange' => 0.67,
                    'securityStatus' => 'NORMAL',
                ],
            ],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.schwab.com');
    $builder = new QuoteHistoryBuilder($pendingRequest);

    $result = $builder->getQuotes(['AAPL']);

    expect($result)->toBeInstanceOf(QuoteResponse::class)
        ->and($result->quotes)->toHaveKey('AAPL');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.schwab.com/quotes?symbols=AAPL&fields=all';
    });
});

test('handles quote api errors via dto', function () {
    Http::fake([
        'https://api.schwab.com/quotes*' => Http::response([
            'errors' => [
                'invalidSymbols' => ['INVALID'],
            ],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.schwab.com');
    $builder = new QuoteHistoryBuilder($pendingRequest);

    $result = $builder->getQuotes(['INVALID']);

    expect($result)->toBeInstanceOf(QuoteResponse::class)
        ->and($result->hasErrors())->toBeTrue()
        ->and($result->getInvalidSymbols())->toContain('INVALID');
});

test('can fetch price history', function () {
    Http::fake([
        'https://api.schwab.com/pricehistory*' => Http::response(['candles' => []]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.schwab.com');
    $builder = new QuoteHistoryBuilder($pendingRequest);

    $result = $builder->getPriceHistory('AAPL', ['periodType' => 'day']);

    expect($result)->toHaveKey('candles');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.schwab.com/pricehistory?periodType=day&symbol=AAPL';
    });
});
