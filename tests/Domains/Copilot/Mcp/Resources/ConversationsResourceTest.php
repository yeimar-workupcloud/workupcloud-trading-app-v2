<?php

use App\Domains\Copilot\Mcp\Resources\ConversationsResource;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Identity\User\Models\User;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('conversations resource structure', function () {
    $user = User::factory()->create();
    Conversation::factory()->create(['user_id' => $user->id, 'title' => 'Test Chat']);

    $response = TypeeServer::actingAs($user)->resource(ConversationsResource::class);

    $response->assertOk();
    $response->assertSee('Test Chat');
});
