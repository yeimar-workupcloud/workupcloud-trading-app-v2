<?php

use App\Domains\Identity\Mcp\Resources\UserProfileResource;
use App\Domains\Identity\User\Models\User;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user profile resource', function () {
    $user = User::factory()->create(['name' => 'John Doe']);

    $response = TypeeServer::actingAs($user)->resource(UserProfileResource::class);

    $response->assertOk();
    $response->assertSee('John Doe');
    $response->assertSee($user->email);
});
