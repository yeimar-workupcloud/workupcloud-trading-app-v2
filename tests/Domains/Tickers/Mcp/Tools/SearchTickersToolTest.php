<?php

use App\Domains\Tickers\Mcp\Tools\SearchTickersTool;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Mcp\Request;

uses(RefreshDatabase::class);

test('search tickers returns results', function () {
    Ticker::factory()->create(['symbol' => 'AAPL', 'name' => 'Apple Inc.']);
    Ticker::factory()->create(['symbol' => 'MSFT', 'name' => 'Microsoft Corp.']);

    $request = Mockery::mock(Request::class);
    $request->shouldReceive('string')->with('query')->andReturn('Apple');
    $request->shouldReceive('integer')->with('limit', 10)->andReturn(10);

    $tool = new SearchTickersTool;
    $response = $tool->handle($request);

    $reflection = new \ReflectionObject($response);
    $structuredContent = $reflection->getProperty('structuredContent')->getValue($response);

    expect($structuredContent)->toBeArray()
        ->and($structuredContent)->toHaveKey('tickers')
        ->and($structuredContent['tickers'])->toBeArray();

    $tickers = collect($structuredContent['tickers']);
    expect($tickers->contains('symbol', 'AAPL'))->toBeTrue()
        ->and($tickers->contains('name', 'Apple Inc.'))->toBeTrue()
        ->and($tickers->contains('symbol', 'MSFT'))->toBeFalse();
});

test('search tickers limit', function () {
    Ticker::factory()->count(15)->create(['name' => 'Test Company']);

    $request = Mockery::mock(Request::class);
    $request->shouldReceive('string')->with('query')->andReturn('Test');
    $request->shouldReceive('integer')->with('limit', 10)->andReturn(5);

    $tool = new SearchTickersTool;
    $response = $tool->handle($request);

    $reflection = new \ReflectionObject($response);
    $structuredContent = $reflection->getProperty('structuredContent')->getValue($response);

    expect($structuredContent)->toBeArray()
        ->and($structuredContent)->toHaveKey('tickers')
        ->and($structuredContent['tickers'])->toBeArray()
        ->and($structuredContent['tickers'])->toHaveCount(5);
});
