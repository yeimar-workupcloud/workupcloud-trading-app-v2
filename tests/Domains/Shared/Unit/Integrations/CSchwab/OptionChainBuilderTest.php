<?php

declare(strict_types=1);

use App\Services\Integrations\CSchwab\Builders\OptionChainBuilder;
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use Illuminate\Support\Facades\Http;

test('can fetch option chain', function () {
    Http::fake([
        'https://api.schwab.com/chains*' => Http::response(['chain' => []]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.schwab.com');
    $builder = new OptionChainBuilder($pendingRequest);

    $result = $builder->getChain('AAPL');

    expect($result)->toHaveKey('chain');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.schwab.com/chains?symbol=AAPL&contractType=ALL';
    });
});

test('can fetch expiration chain', function () {
    Http::fake([
        'https://api.schwab.com/expirationchain*' => Http::response(['expirations' => []]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.schwab.com');
    $builder = new OptionChainBuilder($pendingRequest);

    $result = $builder->getExpirationChain('AAPL');

    expect($result)->toHaveKey('expirations');
});

test('handles chain api errors', function () {
    Http::fake([
        'https://api.schwab.com/chains*' => Http::response([
            'errors' => [['detail' => 'Chain not found']],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.schwab.com');
    $builder = new OptionChainBuilder($pendingRequest);

    $builder->getChain('INVALID');
})->throws(CSchwabApiException::class, 'Chain not found');
