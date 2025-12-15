<?php

use App\Domains\Copilot\Actions\CreateConversationAction;
use App\Domains\Copilot\Data\ConversationData;
use App\Domains\Copilot\Data\CreateConversationData;
use App\Domains\Copilot\Mcp\Tools\CreateConversationTool;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Identity\User\Models\User;
use App\Mcp\Servers\TypeeServer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('create conversation tool', function () {
    $user = User::factory()->create();
    $conversation = Conversation::factory()->create(['user_id' => $user->id, 'title' => 'New Chat']);
    $conversationData = ConversationData::fromModel($conversation); // Convert model to DTO

    $mockAction = Mockery::mock(CreateConversationAction::class);
    $mockAction->shouldReceive('execute')
        ->once()
        ->with(Mockery::type(CreateConversationData::class))
        ->andReturn($conversationData); // Return DTO

    $this->instance(CreateConversationAction::class, $mockAction);

    $response = TypeeServer::actingAs($user)->tool(CreateConversationTool::class, [
        'title' => 'New Chat',
    ]);

    $response->assertOk();
    $response->assertSee('New Chat');
});
