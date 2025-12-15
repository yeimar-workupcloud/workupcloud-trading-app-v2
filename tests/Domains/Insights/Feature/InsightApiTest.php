<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Insights\Models\Insight as Analysis;
use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Models\Agent;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
});

test('can list all insights', function (): void {
    Analysis::factory()->count(5)->completed()->create();
    Analysis::factory()->count(2)->pending()->create(); // Should not appear

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/insights');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'object',
                    'ticker' => [
                        'symbol',
                    ],
                    'status' => [
                        'current',
                        'is_completed',
                        'is_failed',
                    ],
                    'summary',
                    'analysis',
                    'recommendations',
                    'news',
                    'sources',
                    'metadata',
                    '_links',
                ],
            ],
            'links',
            'meta',
        ]);

    expect($response->json('data'))->toHaveCount(5);
});

test('can filter insights by ticker', function (): void {
    Analysis::factory()->withSymbol('AAPL')->count(3)->completed()->create();
    Analysis::factory()->withSymbol('GOOGL')->count(2)->completed()->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/insights?ticker=AAPL');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(3);
    foreach ($data as $insight) {
        expect($insight['ticker']['symbol'])->toBe('AAPL');
    }
});

test('can show a specific insight', function (): void {
    $insight = Analysis::factory()->completed()->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/insights/{$insight->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'ticker' => [
                    'symbol',
                ],
                'status' => [
                    'current',
                    'is_completed',
                    'is_failed',
                ],
            ],
        ])
        ->assertJsonPath('data.id', $insight->id)
        ->assertJsonPath('data.ticker.symbol', $insight->symbol);
});

test('returns 404 when insight does not exist', function (): void {
    $nonExistentId = '00000000-0000-0000-0000-000000000000';

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/insights/{$nonExistentId}");

    $response->assertNotFound();
});

test('can create a new insight', function (): void {
    $payload = [
        'symbol' => 'AAPL',
    ];

    Agent::factory()->create([
        'user_id' => $this->user->id,
        'type' => AgentType::MARKET_RESEARCHER,
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/insights', $payload);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'ticker' => [
                    'symbol',
                ],
                'status' => [
                    'current',
                ],
            ],
        ])
        ->assertJsonPath('data.ticker.symbol', 'AAPL');
});

test('validates required fields when creating insight', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/insights', []);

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
    expect(collect($json['error']['details'])->contains(fn($detail) => $detail['source']['pointer'] === '/symbol'))->toBeTrue();
});



test('requires authentication to list insights', function (): void {
    $response = $this->getJson('/api/v1/insights');

    $response->assertUnauthorized()
        ->assertJson([
            'error' => [
                'status' => 401,
                'code' => 'UNAUTHENTICATED',
                'title' => 'Authentication is required.',
            ],
        ]);
});

test('requires authentication to show insight', function (): void {
    $insight = Analysis::factory()->create();

    $response = $this->getJson("/api/v1/insights/{$insight->id}");

    $response->assertUnauthorized();
});

test('requires authentication to create insight', function (): void {
    $response = $this->postJson('/api/v1/insights', [
        'ticker' => 'AAPL',
    ]);

    $response->assertUnauthorized();
});

test('can paginate insights', function (): void {
    Analysis::factory()->count(25)->completed()->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/insights?page[size]=10&page[number]=2');

    $response->assertOk()
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 10);
});

test('can list empty insights collection', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/insights');

    $response->assertOk()
        ->assertJsonPath('meta.total', 0)
        ->assertJsonPath('data', []);
});
