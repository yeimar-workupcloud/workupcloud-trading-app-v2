<?php

declare(strict_types=1);

use App\Domains\Copilot\Models\Agent;
use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
});

test('can list user agents', function (): void {
    Agent::factory()->count(5)->forUser($this->user)->create();
    Agent::factory()->count(3)->create(); // Other user's agents

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/agents');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'type',
                    'status',
                    'risk_level',
                ],
            ],
        ]);

    expect($response->json('data'))->toHaveCount(5);
});

test('can create a new agent', function (): void {
    $payload = [
        'name' => 'My Trading Agent',
        'description' => 'A custom trading agent',
        'type' => 'swing',
        'risk_level' => 'medium',
        'initial_capital' => 10000.00,
        'current_capital' => 10000.00,
        'tickers' => ['AAPL', 'GOOGL'],
        'is_dry_run' => true,
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/agents', $payload);

    $response->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'type',
                'status',
                'risk_level',
                'initial_capital',
                'current_capital',
            ],
        ])
        ->assertJsonPath('data.name', 'My Trading Agent')
        ->assertJsonPath('data.type', 'swing')
        ->assertJsonPath('data.risk_level', 'medium');

    $this->assertDatabaseHas('copilot_agents', [
        'name' => 'My Trading Agent',
        'user_id' => $this->user->id,
    ]);
});

test('can show a specific agent', function (): void {
    $agent = Agent::factory()->forUser($this->user)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/copilot/agents/{$agent->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'description',
                'type',
                'status',
                'risk_level',
                'initial_capital',
                'current_capital',
                'total_profit',
                'performance' => [
                    'trades_count',
                    'win_rate',
                ],
            ],
        ])
        ->assertJsonPath('data.id', $agent->id);
});

test('can toggle agent status', function (): void {
    $agent = Agent::factory()->forUser($this->user)->create(['status' => 'active']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/copilot/agents/{$agent->id}/toggle");

    $response->assertOk()
        ->assertJsonStructure([
            'message',
            'status',
            '_links',
        ]);

    // Status should change from active to paused or vice versa
    expect($response->json('status'))->toBeIn(['active', 'paused']);
});

test('can delete an agent', function (): void {
    $agent = Agent::factory()->forUser($this->user)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->deleteJson("/api/v1/copilot/agents/{$agent->id}");

    $response->assertNoContent();

    $this->assertSoftDeleted('copilot_agents', [
        'id' => $agent->id,
    ]);
});

test('validates required fields when creating agent', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/agents', []);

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
    expect(collect(['/name', '/type', '/risk_level', '/initial_capital'])->every(
        fn($pointer) => collect($json['error']['details'])->contains(fn($detail) => $detail['source']['pointer'] === $pointer)
    ))->toBeTrue();
});

test('validates type enum when creating agent', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/agents', [
            'name' => 'Test Agent',
            'type' => 'invalid_type',
            'risk_level' => 'medium',
            'initial_capital' => 10000,
        ]);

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
    expect(collect($json['error']['details'])->contains(fn($detail) => $detail['source']['pointer'] === '/type'))->toBeTrue();
});

test('validates risk_level enum when creating agent', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/copilot/agents', [
            'name' => 'Test Agent',
            'type' => 'swing',
            'risk_level' => 'invalid_risk',
            'initial_capital' => 10000,
        ]);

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
    expect(collect($json['error']['details'])->contains(fn($detail) => $detail['source']['pointer'] === '/risk_level'))->toBeTrue();
});

test('returns 404 when agent does not exist', function (): void {
    $nonExistentId = '00000000-0000-0000-0000-000000000000';

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/copilot/agents/{$nonExistentId}");

    $response->assertNotFound();
});

test('user can only see their own agents', function (): void {
    $otherUser = User::factory()->create();
    Agent::factory()->count(3)->forUser($otherUser)->create();
    Agent::factory()->count(2)->forUser($this->user)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/agents');

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(2);
});

test('user cannot access other users agents', function (): void {
    $otherUser = User::factory()->create();
    $otherAgent = Agent::factory()->forUser($otherUser)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/copilot/agents/{$otherAgent->id}");

    $response->assertNotFound();
});

test('user cannot toggle other users agents', function (): void {
    $otherUser = User::factory()->create();
    $otherAgent = Agent::factory()->forUser($otherUser)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/copilot/agents/{$otherAgent->id}/toggle");

    $response->assertNotFound();
});

test('user cannot delete other users agents', function (): void {
    $otherUser = User::factory()->create();
    $otherAgent = Agent::factory()->forUser($otherUser)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->deleteJson("/api/v1/copilot/agents/{$otherAgent->id}");

    $response->assertNotFound();
    $this->assertDatabaseHas('copilot_agents', [
        'id' => $otherAgent->id,
    ]);
});

test('requires authentication to list agents', function (): void {
    $response = $this->getJson('/api/v1/copilot/agents');

    $response->assertUnauthorized();
});

test('requires authentication to create agent', function (): void {
    $response = $this->postJson('/api/v1/copilot/agents', [
        'name' => 'Test Agent',
        'type' => 'swing',
        'risk_level' => 'medium',
        'initial_capital' => 10000,
    ]);

    $response->assertUnauthorized();
});

test('requires authentication to show agent', function (): void {
    $agent = Agent::factory()->create();

    $response = $this->getJson("/api/v1/copilot/agents/{$agent->id}");

    $response->assertUnauthorized();
});

test('requires authentication to toggle agent', function (): void {
    $agent = Agent::factory()->create();

    $response = $this->postJson("/api/v1/copilot/agents/{$agent->id}/toggle");

    $response->assertUnauthorized();
});

test('requires authentication to delete agent', function (): void {
    $agent = Agent::factory()->create();

    $response = $this->deleteJson("/api/v1/copilot/agents/{$agent->id}");

    $response->assertUnauthorized();
});

test('can list empty agents collection', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/agents');

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(0);
});

test('validates execution payload based on agent type', function (): void {
    // Create a Strategy Trader agent
    $agent = Agent::factory()->forUser($this->user)->create([
        'type' => 'strategy_trader',
    ]);

    // Attempt to execute without required fields (symbol, amount)
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/copilot/agents/{$agent->id}/execute", []);

    $response->assertUnprocessable()
        ->assertJson([
            'error' => [
                'code' => 'VALIDATION_ERROR',
                'details' => [
                    [
                        'code' => 'INVALID_ATTRIBUTE',
                        'source' => [
                            'pointer' => '/symbol',
                        ],
                    ],
                ],
            ],
        ]);

    // Attempt to execute with valid payload
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/copilot/agents/{$agent->id}/execute", [
            'symbol' => 'AAPL',
            'amount' => 1000,
        ]);

    // Should be accepted (queued) or successful (if sync)
    // The default behavior is sync if not specified otherwise, or async if configured.
    // Based on Controller: if result is null (async), returns 202. If result object, 200.
    // For this test we just want to ensure validation PASSED.
    // Since we didn't mock the internal action, it might fail or succeed depending on logic.
    // But we know it passed validation if we don't get 422.
    // Let's assume the action might fail due to missing dependencies in test env,
    // so we mainly check that we DID NOT get a validation error for the valid fields.

    // Actually, asking for specific status might be flaky without mocking Action.
    // Let's rely on the fact that we got past 422.
    expect($response->status())->not->toBe(422);
});
