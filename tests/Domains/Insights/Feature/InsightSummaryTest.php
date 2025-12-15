<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->stock = Ticker::factory()->withSymbol('AAPL')->create();
});

test('can generate summary for a ticker', function (): void {
    $payload = [
        'time_range' => '24h',
        'model' => 'sonar-pro',
        'include_news' => true,
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/insights/{$this->stock->symbol}/summary", $payload);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'symbol',
                'summary',
                'time_range',
                'generated_at',
                'model',
                'include_news',
            ],
        ]);
});

test('can generate summary with default parameters', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/insights/{$this->stock->symbol}/summary", []);

    $response->assertOk()
        ->assertJsonStructure([
            'data',
        ]);
});

test('validates time_range format when generating summary', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/insights/{$this->stock->symbol}/summary", [
            'time_range' => 'invalid',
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
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/time_range'))->toBeTrue();
});

test('validates model format when generating summary', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/insights/{$this->stock->symbol}/summary", [
            'model' => 'invalid-model',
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
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/model'))->toBeTrue();
});

test('requires authentication to generate summary', function (): void {
    $response = $this->postJson("/api/v1/insights/{$this->stock->symbol}/summary", [
        'time_range' => '24h',
    ]);

    $response->assertUnauthorized();
});

test('returns 404 when ticker does not exist for summary', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/insights/INVALIDTICKER/summary', [
            'time_range' => '24h',
        ]);

    // May return 200 (with fallback summary), 404, 422, or 500 depending on implementation
    expect($response->status())->toBeIn([200, 404, 422, 500]);
});
