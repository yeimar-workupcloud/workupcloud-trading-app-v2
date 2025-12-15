<?php

use App\Domains\System\Mcp\Resources\SystemHealthResource;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('system health resource', function () {
    $response = TypeeServer::resource(SystemHealthResource::class);

    $response->assertOk();
    $response->assertSee('status');
    $response->assertSee('database');
});
