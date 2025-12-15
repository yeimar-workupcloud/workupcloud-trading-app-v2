<?php

use App\Domains\Identity\Mcp\Tools\UpdateUserProfileTool;
use App\Domains\Identity\User\Models\User;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

test('update user profile tool', function () {
    $user = User::factory()->create(['name' => 'Old Name']);

    $response = TypeeServer::actingAs($user)->tool(UpdateUserProfileTool::class, [
        'name' => 'New Name',
    ]);

    $response->assertOk();
    assertDatabaseHas('users', ['id' => $user->id, 'name' => 'New Name']);
});
