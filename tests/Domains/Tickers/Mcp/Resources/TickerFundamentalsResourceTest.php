<?php

use App\Domains\Tickers\Mcp\Resources\TickerFundamentalsResource;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Mcp\Request;

uses(RefreshDatabase::class);

test('ticker fundamentals resource', function () {
    Ticker::factory()->create([
        'symbol' => 'AAPL',
        'name' => 'Apple Inc.',
        'sector' => 'Technology',
        'industry' => 'Consumer Electronics',
        'ceo' => 'Tim Cook',
        'website' => 'https://apple.com',
        'headquarters' => 'Cupertino, CA',
        'employees' => 164000,
        'founded' => 1976,
        'market_cap' => 3000000000000,
        'pe_ratio' => 30.50,
        'dividend_yield' => 0.005,
        'beta' => 1.25,
        'description' => 'A leading technology company known for iPhones and Macs.',
    ]);

    $resource = new TickerFundamentalsResource;
    $mcpRequest = new Request(['symbol' => 'AAPL']);
    $response = $resource->handle($mcpRequest);

    expect($response)->not->toBeNull()
        ->and($response->getStructuredContent())->not->toBeEmpty()
        ->and($response->getStructuredContent()['name'])->toBe('Apple Inc.')
        ->and($response->getStructuredContent()['ceo'])->toBe('Tim Cook');
});
