<?php

use App\Domains\Insights\Mcp\Resources\RecentInsightsResource;
use App\Domains\Insights\Models\Insight;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('recent insights resource', function () {
    Insight::factory()->create(['title' => 'Market Uptrend']);

    $response = TypeeServer::resource(RecentInsightsResource::class);

    $response->assertOk();
    $response->assertSee('Market Uptrend');
});
