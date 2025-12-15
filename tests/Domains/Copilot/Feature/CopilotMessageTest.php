<?php

declare(strict_types=1);

use App\Domains\Copilot\Models\Conversation;
use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    Http::fake([
        '*' => Http::response([
            'id' => 'msg_123',
            'choices' => [
                [
                    'message' => [
                        'content' => 'This is a mocked response from Perplexity.',
                        'role' => 'assistant',
                    ],
                ],
            ],
            'usage' => ['total_tokens' => 100],
        ], 200),
    ]);
});

test('can send a message to copilot', function (): void {
    $payload = [
        'message' => 'What is the current price of AAPL?',
        'ticker' => 'AAPL',
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/messages', $payload);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'role',
                'content',
            ],
        ]);
});

test('can send message with conversation_id', function (): void {
    $conversation = Conversation::factory()->create(['user_id' => $this->user->id]);

    $payload = [
        'message' => 'Tell me more about this stock',
        'conversation_id' => $conversation->id,
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/messages', $payload);

    $response->assertOk();
});

test('can send message with streaming', function (): void {
    $payload = [
        'message' => 'Analyze AAPL',
        'stream' => true,
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/messages', $payload);

    // Streaming response returns StreamedResponse, check status code directly
    expect($response->getStatusCode())->toBeIn([200, 201]);
});

test('validates required message field', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/messages', []);

    $response->assertUnprocessable()
        ->assertJson([
            'error' => [
                'status' => 422,
                'code' => 'VALIDATION_ERROR',
                'title' => 'Validation failed for the request payload.',
            ],
        ])
        ->assertJsonStructure([
            'error' => [
                'status',
                'code',
                'title',
                'details' => [
                    '*' => ['code', 'title', 'source' => ['pointer']],
                ],
            ],
            '_links',
        ]);

    $json = $response->json();
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/message'))->toBeTrue();
});

test('requires authentication to send message', function (): void {
    $response = $this->postJson('/api/v1/copilot/messages', [
        'message' => 'Test message',
    ]);

    $response->assertUnauthorized();
});

test('can send message with model parameter', function (): void {
    $payload = [
        'message' => 'What is the market sentiment?',
        'model' => 'gpt-4o',
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/messages', $payload);

    $response->assertOk();
});
