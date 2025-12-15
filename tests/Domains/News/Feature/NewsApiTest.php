<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use App\Models\News\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->ticker = Ticker::factory()->withSymbol('AAPL')->create();
});

test('can get general market news', function (): void {
    // Mock Finnhub API response
    Http::fake([
        'finnhub.io/api/v1/news*' => Http::response([
            [
                'id' => 1,
                'headline' => 'Market News Test',
                'summary' => 'Test summary',
                'source' => 'Reuters',
                'url' => 'https://example.com/news/1',
                'image' => 'https://example.com/image.jpg',
                'category' => 'general',
                'datetime' => time(),
            ],
        ]),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/news/general?limit=10');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'uuid',
                    'object',
                    'title',
                    'summary',
                    'source',
                    'url',
                    'published_at',
                ],
            ],
        ]);
});

test('can get news for a specific ticker', function (): void {
    // Create some cached news
    News::factory()->count(3)->forTicker($this->ticker)->create([
        'published_at' => now()->subHour(),
    ]);

    // Mock Finnhub API response
    Http::fake([
        'finnhub.io/api/v1/company-news*' => Http::response([
            [
                'id' => 1,
                'headline' => 'AAPL News',
                'summary' => 'Apple news summary',
                'source' => 'Bloomberg',
                'url' => 'https://example.com/news/aapl-1',
                'datetime' => time(),
            ],
        ]),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/news/ticker/{$this->ticker->symbol}?days=7");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'summary',
                    'ticker',
                ],
            ],
        ]);
});

test('can get news for multiple tickers', function (): void {
    $ticker2 = Ticker::factory()->withSymbol('MSFT')->create();

    // Mock Finnhub API responses
    Http::fake([
        'finnhub.io/api/v1/company-news*' => Http::response([
            [
                'id' => 1,
                'headline' => 'Stock News',
                'summary' => 'News summary',
                'source' => 'Yahoo',
                'url' => 'https://example.com/news/1',
                'datetime' => time(),
            ],
        ]),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/news/tickers', [
            'symbols' => ['AAPL', 'MSFT'],
            'days' => 7,
        ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'summary',
                ],
            ],
        ]);
});

test('can get news with sentiment analysis', function (): void {
    // Create news with sentiment scores
    News::factory()->forTicker($this->ticker)->create([
        'sentiment_score' => 0.5,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/news/ticker/{$this->ticker->symbol}/sentiment?days=7");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'symbol',
                'sentiment_summary' => [
                    'positive',
                    'negative',
                    'neutral',
                    'average_sentiment',
                    'total_articles',
                ],
                'news',
            ],
        ]);
});

test('validates symbols array in tickers endpoint', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/news/tickers', [
            'symbols' => 'invalid', // Should be array
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['symbols']);
});

test('limits symbols to maximum 5 in tickers endpoint', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/news/tickers', [
            'symbols' => ['AAPL', 'MSFT', 'GOOGL', 'AMZN', 'TSLA', 'NVDA'], // 6 symbols
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['symbols']);
});

test('requires authentication for general news', function (): void {
    $response = $this->getJson('/api/v1/news/general');

    $response->assertUnauthorized();
});

test('requires authentication for ticker news', function (): void {
    $response = $this->getJson('/api/v1/news/ticker/AAPL');

    $response->assertUnauthorized();
});

test('returns empty collection when ticker does not exist', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/news/ticker/INVALID');

    $response->assertStatus(200)
        ->assertJson([
            'data' => [],
        ]);
});
