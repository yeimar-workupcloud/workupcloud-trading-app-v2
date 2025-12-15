<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Support\Facades\Http;

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

test('can generate stock summary', function () {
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
        ->postJson('/api/v1/stocks/AAPL/summary/generate', [
            'time_range' => '24h',
            'model' => 'sonar-pro',
            'include_news' => true,
            'max_length' => 200,
        ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => [
                'symbol' => 'AAPL',
                'time_range' => '24h',
                'model' => 'sonar-pro',
            ],
        ])
        ->assertJsonStructure([
            'success',
            'data' => [
                'symbol',
                'summary',
                'time_range',
                'generated_at',
                'model',
            ],
        ]);
});

test('requires authentication', function () {
    $response = $this->postJson('/api/v1/stocks/AAPL/summary/generate');

    $response->assertStatus(401);
});

test('validates request parameters', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/stocks/AAPL/summary/generate', [
            'time_range' => 'invalid',
            'model' => 'invalid',
            'max_length' => 10,
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['time_range', 'model', 'max_length']);
});
