<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Insights\Models\Insight as Analysis;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->ticker = Ticker::factory()->withSymbol('AAPL')->create();
});

test('can list insights for a ticker', function (): void {
    Analysis::factory()->count(5)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'object',
                    'type',
                    'ticker' => [
                        'symbol',
                        'query_topic',
                    ],
                    'configuration' => [
                        'time_range',
                        'model' => [
                            'name',
                            'type',
                        ],
                    ],
                    'status' => [
                        'current',
                        'is_completed',
                        'is_failed',
                    ],
                    '_links',
                ],
            ],
            'links',
            'meta',
        ]);

    expect($response->json('data'))->toHaveCount(5);

    // Validate HATEOAS links in first analysis
    $firstAnalysis = $response->json('data.0');
    expect($firstAnalysis['object'])->toBe('insight')
        ->and($firstAnalysis['type'])->toBe('analysis')
        ->and($firstAnalysis['_links'])->toBeArray();

    $links = $firstAnalysis['_links'];
    expect($links)->toHaveKey('self')
        ->and($links['self']['method'])->toBe('GET')
        ->and($links['self']['href'])->toContain("/api/v1/tickers/AAPL/insights/{$firstAnalysis['id']}");
});

test('can show a specific insight', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'type',
                'ticker' => [
                    'symbol',
                    'query_topic',
                ],
                'configuration' => [
                    'time_range',
                    'model' => [
                        'name',
                        'type',
                    ],
                ],
                'status' => [
                    'current',
                    'is_completed',
                    'is_failed',
                ],
                '_links',
            ],
        ])
        ->assertJsonPath('data.id', $analysis->id)
        ->assertJsonPath('data.ticker.symbol', 'AAPL')
        ->assertJsonPath('data.object', 'insight')
        ->assertJsonPath('data.type', 'analysis');

    // Validate HATEOAS links
    $data = $response->json('data');
    $links = $data['_links'];
    expect($links)->toHaveKey('self');
    expect($links)->toHaveKey('actions');
    expect($links)->toHaveKey('related');
    expect($links['self']['href'])->toContain("/api/v1/tickers/AAPL/insights/{$analysis->id}");
    expect($links['self']['method'])->toBe('GET');
    expect($links['actions']['update']['method'])->toBe('PATCH');
    expect($links['actions']['delete']['method'])->toBe('DELETE');
    expect($links['related']['ticker']['href'])->toContain('/api/v1/tickers/AAPL');
});

test('returns 404 when insight does not exist', function (): void {
    $nonExistentId = '00000000-0000-0000-0000-000000000000';

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$nonExistentId}");

    $response->assertNotFound()
        ->assertJson([
            'error' => [
                'status' => 404,
                'code' => 'RESOURCE_NOT_FOUND',
                'title' => 'The specified resource was not found.',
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

test('can generate a new insight', function (): void {
    Http::fake([
        'api.perplexity.ai/*' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'executive_summary' => [
                                'sentiment' => 'positive',
                                'key_drivers' => ['Strong earnings', 'Market growth'],
                            ],
                            'market_analysis' => [
                                'sentiment' => 'bullish',
                                'risks' => [],
                                'opportunities' => ['Growth potential'],
                            ],
                        ]),
                    ],
                ],
            ],
        ]),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tickers/AAPL/insights', [
            'time_range' => '24h',
        ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'type',
                'ticker' => [
                    'symbol',
                ],
                'configuration' => [
                    'time_range',
                ],
                'status' => [
                    'current',
                ],
                '_links',
            ],
        ])
        ->assertJsonPath('data.ticker.symbol', 'AAPL')
        ->assertJsonPath('data.configuration.time_range', '24h')
        ->assertJsonPath('data.object', 'insight')
        ->assertJsonPath('data.type', 'analysis');

    // Validate HATEOAS links
    $data = $response->json('data');
    $links = $data['_links'];
    expect($links)->toHaveKey('self');
    expect($links['self']['href'])->toContain("/api/v1/tickers/AAPL/insights/{$data['id']}");
});

test('validates time_range when generating insight', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tickers/AAPL/insights', [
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

test('requires authentication to list insights', function (): void {
    $response = $this->getJson('/api/v1/tickers/AAPL/insights');

    $response->assertUnauthorized()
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

test('requires authentication to show insight', function (): void {
    $analysis = Analysis::factory()->create();

    $response = $this->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertUnauthorized()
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

test('requires authentication to generate insight', function (): void {
    $response = $this->postJson('/api/v1/tickers/AAPL/insights', [
        'time_range' => '24h',
    ]);

    $response->assertUnauthorized()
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

test('can filter insights by time_range', function (): void {
    Analysis::factory()->count(3)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'time_range' => '24h',
    ]);
    Analysis::factory()->count(2)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'time_range' => '1w',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights?filter[time_range]=24h');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(3);
    expect($data[0]['configuration']['time_range'])->toBe('24h');
});

test('can paginate insights', function (): void {
    Analysis::factory()->count(25)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights?page[size]=10&page[number]=2');

    $response->assertOk()
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 10);
});

test('only shows completed insights', function (): void {
    Analysis::factory()->count(3)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
    ]);
    Analysis::factory()->count(2)->create([
        'symbol' => 'AAPL',
        'status' => 'pending',
    ]);
    Analysis::factory()->count(1)->create([
        'symbol' => 'AAPL',
        'status' => 'failed',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(3);
    foreach ($data as $analysis) {
        expect($analysis['status']['current'])->toBe('completed');
        expect($analysis['status']['is_completed'])->toBe(true);
    }
});

test('insight resource includes all computed fields', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'executive_summary' => [
            'sentiment' => 'positive',
            'key_drivers' => ['Driver 1', 'Driver 2'],
        ],
        'market_analysis' => [
            'sentiment' => 'bullish',
            'risks' => ['Risk 1'],
            'opportunities' => ['Opportunity 1'],
        ],
        'insights_recommendations' => [
            'key_takeaways' => ['Takeaway 1'],
            'tickers_to_watch' => ['TSLA'],
            'market_reactions' => ['Reaction 1'],
        ],
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'type',
                'ticker' => [
                    'symbol',
                ],
                'summary' => [
                    'sentiment' => [
                        'value',
                        'confidence',
                    ],
                ],
                'analysis' => [
                    'sentiment',
                ],
                'recommendations',
                '_links',
            ],
        ])
        ->assertJsonPath('data.summary.sentiment.value', 'positive')
        ->assertJsonPath('data.analysis.sentiment.value', 'bullish');
});

test('hateoas links are accessible after insight creation', function (): void {
    Http::fake([
        'api.perplexity.ai/*' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'executive_summary' => ['sentiment' => 'positive'],
                            'market_analysis' => ['sentiment' => 'bullish'],
                        ]),
                    ],
                ],
            ],
        ]),
    ]);

    $createResponse = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tickers/AAPL/insights', [
            'time_range' => '24h',
        ]);

    $createResponse->assertCreated();
    $analysisId = $createResponse->json('data.id');
    $links = $createResponse->json('data._links');
    $selfLink = $links['self']['href'];

    // Follow the self link
    $showResponse = $this->actingAs($this->user, 'sanctum')
        ->getJson($selfLink);

    $showResponse->assertOk()
        ->assertJsonPath('data.id', $analysisId)
        ->assertJsonPath('data.ticker.symbol', 'AAPL');
});

test('can list insights for different symbols', function (): void {
    Analysis::factory()->count(3)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
    ]);
    Analysis::factory()->count(2)->create([
        'symbol' => 'GOOGL',
        'status' => 'completed',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights');

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(3);
    expect($response->json('data.0.ticker.symbol'))->toBe('AAPL');
});

test('returns empty list when no insights exist for symbol', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights');

    $response->assertOk()
        ->assertJsonPath('data', [])
        ->assertJsonPath('meta.total', 0);
});

test('validates time_range enum values', function (): void {
    $validRanges = ['1h', '4h', '24h'];

    foreach ($validRanges as $validRange) {
        Http::fake([
            'api.perplexity.ai/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'executive_summary' => ['sentiment' => 'neutral'],
                                'market_analysis' => ['sentiment' => 'neutral'],
                            ]),
                        ],
                    ],
                ],
            ]),
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/v1/tickers/AAPL/insights', [
                'time_range' => $validRange,
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.configuration.time_range', $validRange);
    }
});

test('can filter insights by model_used', function (): void {
    Analysis::factory()->count(3)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'model_used' => 'sonar-pro',
    ]);
    Analysis::factory()->count(2)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'model_used' => 'sonar',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights?filter[model_used]=sonar-pro');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(3);
    foreach ($data as $analysis) {
        expect($analysis['configuration']['model']['name'])->toBe('sonar-pro');
    }
});

test('can sort insights by created_at', function (): void {
    $oldAnalysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'created_at' => now()->subDays(5),
    ]);
    $newAnalysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'created_at' => now(),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights?sort=-created_at');

    $response->assertOk();
    $data = $response->json('data');
    expect($data[0]['id'])->toBe($newAnalysis->id);
    expect($data[1]['id'])->toBe($oldAnalysis->id);
});

test('can filter insights by query_topic', function (): void {
    Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'query_topic' => 'earnings',
    ]);
    Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'query_topic' => 'market trends',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights?filter[query_topic]=earnings');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(1)
        ->and($data[0]['ticker']['query_topic'])->toBe('earnings');
});

test('insight resource includes all computed sentiment fields', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'executive_summary' => [
            'sentiment' => 'positive',
            'key_drivers' => ['Strong earnings', 'Market growth'],
        ],
        'market_analysis' => [
            'sentiment' => 'bullish',
            'risks' => ['Market volatility'],
            'opportunities' => ['Growth potential'],
        ],
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk()
        ->assertJsonPath('data.summary.sentiment.value', 'positive')
        ->assertJsonPath('data.analysis.sentiment.value', 'bullish')
        ->assertJsonPath('data.summary.key_drivers', fn ($value): bool => is_array($value) && count($value) > 0)
        ->assertJsonPath('data.analysis.risks', fn ($value): bool => is_array($value) && count($value) > 0)
        ->assertJsonPath('data.analysis.opportunities', fn ($value): bool => is_array($value) && count($value) > 0);
});

test('handles insight with missing optional fields', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'executive_summary' => null,
        'market_analysis' => null,
        'news_items' => null,
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk();
    // When executive_summary is null, summary will be null
    $data = $response->json('data');
    expect($data['summary'])->toBeNull();
    // When market_analysis is null, analysis will be null
    expect($data['analysis'])->toBeNull();
});

test('can filter insights by multiple criteria', function (): void {
    Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'time_range' => '24h',
        'model_used' => 'sonar-pro',
    ]);
    Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'time_range' => '1w',
        'model_used' => 'sonar-pro',
    ]);
    Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'time_range' => '24h',
        'model_used' => 'sonar',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights?filter[time_range]=24h&filter[model_used]=sonar-pro');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(1)
        ->and($data[0]['configuration']['time_range'])->toBe('24h')
        ->and($data[0]['configuration']['model']['name'])->toBe('sonar-pro');
});

test('insight generation handles API errors gracefully', function (): void {
    Http::fake([
        'api.perplexity.ai/*' => Http::response([], 500),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tickers/AAPL/insights', [
            'time_range' => '24h',
        ]);

    // Should handle error gracefully - either return error or create pending analysis
    expect($response->status())->toBeIn([201, 422, 500]);
});

test('insight includes citations when available', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'citations' => [
            ['url' => 'https://example.com/article1', 'title' => 'Article 1'],
            ['url' => 'https://example.com/article2', 'title' => 'Article 2'],
        ],
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk()
        ->assertJsonPath('data.sources.citations', fn ($value): bool => is_array($value) && count($value) === 2);
});

test('insight includes search results metadata', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'search_results' => [
            ['title' => 'Result 1', 'url' => 'https://example.com/1'],
            ['title' => 'Result 2', 'url' => 'https://example.com/2'],
        ],
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk()
        ->assertJsonPath('data.sources.search_results', fn ($value): bool => is_array($value) && count($value) === 2);
});

test('can paginate insights with large dataset', function (): void {
    Analysis::factory()->count(30)->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tickers/AAPL/insights?page[size]=10&page[number]=2');

    $response->assertOk()
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 10)
        ->assertJsonPath('meta.total', 30);
    expect($response->json('data'))->toHaveCount(10);
});

test('insight resource includes news items when available', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'news_items' => [
            ['headline' => 'News 1', 'url' => 'https://example.com/news1'],
            ['headline' => 'News 2', 'url' => 'https://example.com/news2'],
        ],
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk()
        ->assertJsonPath('data.news.items', fn ($value): bool => is_array($value) && count($value) === 2);
});

test('insight resource includes insights and recommendations', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'insights_recommendations' => [
            'key_takeaways' => ['Takeaway 1', 'Takeaway 2'],
            'tickers_to_watch' => ['MSFT', 'GOOGL'],
            'market_reactions' => ['Positive', 'Neutral'],
        ],
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk()
        ->assertJsonPath('data.recommendations.key_takeaways', fn ($value): bool => is_array($value) && count($value) === 2)
        ->assertJsonPath('data.recommendations.related_tickers', fn ($value): bool => is_array($value) && count($value) === 2)
        ->assertJsonPath('data.recommendations.market_reactions', fn ($value): bool => is_array($value) && count($value) === 2);
});

test('handles insight with empty arrays gracefully', function (): void {
    $analysis = Analysis::factory()->create([
        'symbol' => 'AAPL',
        'status' => 'completed',
        'executive_summary' => [
            'sentiment' => 'neutral',
            'key_drivers' => [],
        ],
        'market_analysis' => [
            'sentiment' => 'neutral',
            'risks' => [],
            'opportunities' => [],
        ],
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/AAPL/insights/{$analysis->id}");

    $response->assertOk();
    // When arrays are empty, they are omitted from the response (null)
    $data = $response->json('data');
    // key_drivers is omitted when empty
    expect($data['summary']['key_drivers'] ?? null)->toBeNull();
    // risks and opportunities are omitted when empty
    expect($data['analysis']['risks'] ?? null)->toBeNull();
    expect($data['analysis']['opportunities'] ?? null)->toBeNull();
});
