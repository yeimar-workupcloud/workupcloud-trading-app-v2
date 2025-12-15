<?php

use App\Domains\Tickers\Mcp\Tools\CreateTickerTool;
use App\Domains\Tickers\Mcp\Tools\DeleteTickerTool;
use App\Domains\Tickers\Mcp\Tools\UpdateTickerTool;
use App\Domains\Tickers\Models\Ticker;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

uses(RefreshDatabase::class);

test('create ticker tool', function () {
    $response = TypeeServer::tool(CreateTickerTool::class, [
        'symbol' => 'TEST',
        'name' => 'Test Corp',
        'sector' => 'Tech',
    ]);

    $response->assertOk();
    $response->assertSee('TEST');
    assertDatabaseHas('tickers', ['symbol' => 'TEST', 'name' => 'Test Corp']);
});

test('update ticker tool', function () {
    $ticker = Ticker::factory()->create(['symbol' => 'OLD', 'is_active' => true]);

    $response = TypeeServer::tool(UpdateTickerTool::class, [
        'symbol' => 'OLD',
        'is_active' => false,
        'name' => 'New Name',
    ]);

    $response->assertOk();
    assertDatabaseHas('tickers', [
        'id' => $ticker->id,
        'is_active' => false,
        'name' => 'New Name',
    ]);
});

test('delete ticker tool', function () {
    $ticker = Ticker::factory()->create(['symbol' => 'DEL']);

    $response = TypeeServer::tool(DeleteTickerTool::class, [
        'symbol' => 'DEL',
        'confirm' => true,
    ]);

    $response->assertOk();
    assertDatabaseMissing('tickers', ['id' => $ticker->id]);
});

test('delete ticker fails without confirm', function () {
    $ticker = Ticker::factory()->create(['symbol' => 'SAFE']);

    $response = TypeeServer::tool(DeleteTickerTool::class, [
        'symbol' => 'SAFE',
        'confirm' => false,
    ]);

    $response->assertHasErrors();
    assertDatabaseHas('tickers', ['id' => $ticker->id]);
});
