<?php

declare(strict_types=1);

use App\Domains\Copilot\Models\Conversation;
use App\Domains\Copilot\Models\Message;
use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
});

test('can list user conversations', function (): void {
    Conversation::factory()->count(5)->create(['user_id' => $this->user->id]);
    Conversation::factory()->count(3)->create(); // Other user's conversations

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/conversations');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'context_ticker',
                    'created_at',
                ],
            ],
        ]);

    expect($response->json('data'))->toHaveCount(5);
});

test('can show a specific conversation with messages', function (): void {
    $conversation = Conversation::factory()->create(['user_id' => $this->user->id]);
    Message::factory()->count(3)->create(['copilot_conversation_id' => $conversation->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/copilot/conversations/{$conversation->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'conversation' => [
                'id',
                'title',
                'context_ticker',
            ],
            'messages' => [
                '*' => [
                    'id',
                    'role',
                    'content',
                ],
            ],
        ])
        ->assertJsonPath('conversation.id', $conversation->id);

    expect($response->json('messages'))->toHaveCount(3);
});

test('can delete a conversation', function (): void {
    $conversation = Conversation::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->deleteJson("/api/v1/copilot/conversations/{$conversation->id}");

    $response->assertNoContent();

    $this->assertSoftDeleted('copilot_conversations', [
        'id' => $conversation->id,
    ]);
});

test('returns 404 when conversation does not exist', function (): void {
    $nonExistentId = '00000000-0000-0000-0000-000000000000';

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/copilot/conversations/{$nonExistentId}");

    $response->assertNotFound();
});

test('user can only see their own conversations', function (): void {
    $otherUser = User::factory()->create();
    Conversation::factory()->count(3)->create(['user_id' => $otherUser->id]);
    Conversation::factory()->count(2)->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/conversations');

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(2);
});

test('user cannot access other users conversations', function (): void {
    $otherUser = User::factory()->create();
    $otherConversation = Conversation::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/copilot/conversations/{$otherConversation->id}");

    $response->assertNotFound();
});

test('user cannot delete other users conversations', function (): void {
    $otherUser = User::factory()->create();
    $otherConversation = Conversation::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->deleteJson("/api/v1/copilot/conversations/{$otherConversation->id}");

    $response->assertNotFound();
    $this->assertDatabaseHas('copilot_conversations', [
        'id' => $otherConversation->id,
    ]);
});

test('requires authentication to list conversations', function (): void {
    $response = $this->getJson('/api/v1/copilot/conversations');

    $response->assertUnauthorized();
});

test('requires authentication to show conversation', function (): void {
    $conversation = Conversation::factory()->create();

    $response = $this->getJson("/api/v1/copilot/conversations/{$conversation->id}");

    $response->assertUnauthorized();
});

test('requires authentication to delete conversation', function (): void {
    $conversation = Conversation::factory()->create();

    $response = $this->deleteJson("/api/v1/copilot/conversations/{$conversation->id}");

    $response->assertUnauthorized();
});

test('can list empty conversations collection', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/conversations');

    $response->assertOk();
    expect($response->json('data'))->toBeArray()
        ->and($response->json('data'))->toHaveCount(0);
});
