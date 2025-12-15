<?php

use App\Domains\Tickers\Mcp\Resources\MarketStatusResource;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('market status resource returns valid structure', function () {
    $response = TypeeServer::resource(MarketStatusResource::class);

    $response->assertOk();
    $response->assertSee('market');
    $response->assertSee('status');
    $response->assertSee('is_open');
    $response->assertSee('local_time');

    $response->assertSee('US');
    $response->assertSee('NASDAQ');
});
