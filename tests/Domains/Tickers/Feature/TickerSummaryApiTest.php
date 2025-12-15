<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('can generate ticker summary', function (): void {
    $user = User::factory()->create();

    // Mock external API responses
    Http::fake([
        'www.alphavantage.co/*' => Http::response([
            'Global Quote' => [
                '05. price' => '150.00',
                '09. change' => '2.50',
                '10. change percent' => '1.69%',
                '06. volume' => '1000000',
            ],
        ]),
        'finnhub.io/*' => Http::response([
            [
                'headline' => 'Test news headline',
                'summary' => 'Test news summary',
                'datetime' => time(),
            ],
        ]),
        'api.perplexity.ai/*' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => 'AAPL is showing strong performance with positive market sentiment.',
                    ],
                ],
            ],
        ]),
    ]);

    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/insights/AAPL/summary', [
            'time_range' => '24h',
            'model' => 'sonar-pro',
            'include_news' => true,
            'max_length' => 200,
        ]);

    $response->assertStatus(200)
        ->assertJson([
            'data' => [
                'symbol' => 'AAPL',
                'time_range' => '24h',
                'model' => 'sonar-pro',
            ],
        ])
        ->assertJsonStructure([
            'data' => [
                'symbol',
                'summary',
                'time_range',
                'generated_at',
                'model',
            ],
        ]);
});

test('requires authentication', function (): void {
    $response = $this->postJson('/api/v1/insights/AAPL/summary');

    $response->assertStatus(401)
        ->assertJson([
            'error' => [
                'status' => 401,
                'code' => 'UNAUTHENTICATED',
                'title' => 'Authentication is required.',
            ],
        ])
        ->assertJsonStructure([
            'error' => [
                'status',
                'code',
                'title',
            ],
            '_links',
        ]);
});

test('validates request parameters', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/insights/AAPL/summary', [
            'time_range' => 'invalid',
            'model' => 'invalid',
            'max_length' => 10,
        ]);

    $response->assertStatus(422)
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
    expect(collect(['/time_range', '/model', '/max_length'])->every(fn ($pointer) => collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === $pointer)
    ))->toBeTrue();
});
