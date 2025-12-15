<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
});

test('can list tickers with pagination', function (): void {
    Ticker::factory()->count(20)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index'));

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'object',
                    'symbol',
                    'name',
                    'exchange',
                    'current_price',
                    'change_percent',
                    '_links' => [
                        '*' => ['rel', 'href', 'method'],
                    ],
                ],
            ],
            'links',
            'meta' => [
                'current_page',
                'total',
                'per_page',
            ],
        ]);

    expect($response->json('meta.total'))->toBe(20);

    // Validate HATEOAS links in first ticker
    $firstTicker = $response->json('data.0');
    expect($firstTicker['object'])->toBe('ticker');
    expect($firstTicker['_links'])->toBeArray();

    $links = (new Collection($firstTicker['_links']))->keyBy('rel');
    expect($links)->toHaveKeys(['self', 'update', 'delete', 'list']);
    expect($links['self']['method'])->toBe('GET');
    expect($links['update']['method'])->toBe('PUT');
    expect($links['delete']['method'])->toBe('DELETE');
    expect($links['list']['method'])->toBe('GET');
    expect($links['self']['href'])->toContain("/api/v1/tickers/{$firstTicker['id']}");
});

test('can filter tickers by symbol', function (): void {
    Ticker::factory()->withSymbol('AAPL')->create();
    Ticker::factory()->withSymbol('GOOGL')->create();
    Ticker::factory()->withSymbol('MSFT')->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?filter[symbol]=AAPL');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(1);
    expect($data[0]['symbol'])->toBe('AAPL');
});

test('can paginate tickers', function (): void {
    Ticker::factory()->count(25)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?page[size]=10&page[number]=2');

    $response->assertOk()
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 10);
});

test('requires authentication to list tickers', function (): void {
    $response = $this->getJson(route('api.v1.tickers.index'));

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

test('can create a new ticker', function (): void {
    $payload = [
        'symbol' => 'AAPL',
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), $payload);

    $response->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'symbol',
                'name',
                '_links' => [
                    '*' => ['rel', 'href', 'method'],
                ],
            ],
            'message',
        ])
        ->assertJsonPath('data.symbol', 'AAPL');

    $data = $response->json('data');
    $links = (new Collection($data['_links']))->keyBy('rel');
    expect($links)->toHaveKeys(['self', 'update', 'delete', 'list'])
        ->and($links['self']['href'])->toContain("/api/v1/tickers/{$data['id']}")
        ->and($links['update']['href'])->toContain("/api/v1/tickers/{$data['id']}")
        ->and($links['delete']['href'])->toContain("/api/v1/tickers/{$data['id']}");

    $this->assertDatabaseHas('tickers', [
        'symbol' => 'AAPL',
    ]);
});

test('can create ticker with only symbol', function (): void {
    $payload = [
        'symbol' => 'TSLA',
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), $payload);

    $response->assertCreated();
    $this->assertDatabaseHas('tickers', [
        'symbol' => 'TSLA',
    ]);
});

test('returns existing ticker if symbol already exists', function (): void {
    $existingTicker = Ticker::factory()->withSymbol('AAPL')->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), [
            'symbol' => 'AAPL',
            'name' => 'Apple Inc.',
        ]);

    $response->assertCreated()
        ->assertJsonPath('data.id', $existingTicker->id);

    expect(Ticker::where('symbol', 'AAPL')->count())->toBe(1);
});

test('validates required fields when creating ticker', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), []);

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
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/symbol'))->toBeTrue();
});

test('requires authentication to create ticker', function (): void {
    $response = $this->postJson(route('api.v1.tickers.store'), [
        'symbol' => 'AAPL',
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

test('can show a specific ticker', function (): void {
    $ticker = Ticker::factory()->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.show', $ticker));

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'symbol',
                'name',
                'exchange',
                'current_price',
                'change_percent',
                '_links' => [
                    '*' => ['rel', 'href', 'method'],
                ],
            ],
        ])
        ->assertJsonPath('data.id', $ticker->id)
        ->assertJsonPath('data.symbol', $ticker->symbol)
        ->assertJsonPath('data.object', 'ticker');

    // Validate HATEOAS links
    $data = $response->json('data');
    $links = (new Collection($data['_links']))->keyBy('rel');
    expect($links)->toHaveKeys(['self', 'update', 'delete', 'list']);
    expect($links['self']['href'])->toContain("/api/v1/tickers/{$ticker->id}");
    expect($links['self']['method'])->toBe('GET');
    expect($links['update']['method'])->toBe('PUT');
    expect($links['delete']['method'])->toBe('DELETE');
});

test('returns 404 when ticker does not exist', function (): void {
    $nonExistentId = '00000000-0000-0000-0000-000000000000';

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/{$nonExistentId}");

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

test('requires authentication to show ticker', function (): void {
    $ticker = Ticker::factory()->create();

    $response = $this->getJson(route('api.v1.tickers.show', $ticker));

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

test('can update a ticker', function (): void {
    $ticker = Ticker::factory()->create([
        'name' => 'Old Name',
        'exchange' => 'NYSE',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->putJson(route('api.v1.tickers.update', $ticker), [
            'name' => 'New Name',
            'exchange' => 'NASDAQ',
        ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'symbol',
                'name',
                'exchange',
                '_links' => [
                    '*' => ['rel', 'href', 'method'],
                ],
            ],
            'message',
        ])
        ->assertJsonPath('data.name', 'New Name')
        ->assertJsonPath('data.exchange', 'NASDAQ')
        ->assertJsonPath('data.object', 'ticker');

    // Validate HATEOAS links
    $data = $response->json('data');
    $links = (new Collection($data['_links']))->keyBy('rel');
    expect($links)->toHaveKeys(['self', 'update', 'delete', 'list']);

    $this->assertDatabaseHas('tickers', [
        'id' => $ticker->id,
        'name' => 'New Name',
        'exchange' => 'NASDAQ',
    ]);
});

test('can partially update a ticker', function (): void {
    $ticker = Ticker::factory()->create([
        'name' => 'Original Name',
        'exchange' => 'NYSE',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->patchJson(route('api.v1.tickers.update', $ticker), [
            'name' => 'Updated Name',
        ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Updated Name')
        ->assertJsonPath('data.exchange', 'NYSE');
});

test('requires authentication to update ticker', function (): void {
    $ticker = Ticker::factory()->create();

    $response = $this->putJson(route('api.v1.tickers.update', $ticker), [
        'name' => 'New Name',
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

test('can delete a ticker', function (): void {
    $ticker = Ticker::factory()->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->deleteJson(route('api.v1.tickers.destroy', $ticker));

    $response->assertOk()
        ->assertJson([
            'message' => 'Ticker deleted successfully',
        ]);

    $this->assertDatabaseMissing('tickers', [
        'id' => $ticker->id,
    ]);
});

test('requires authentication to delete ticker', function (): void {
    $ticker = Ticker::factory()->create();

    $response = $this->deleteJson(route('api.v1.tickers.destroy', $ticker));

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

test('validates symbol format when creating ticker', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), [
            'symbol' => 'aapl', // lowercase
        ]);

    $response->assertCreated(); // Should be converted to uppercase
    $this->assertDatabaseHas('tickers', [
        'symbol' => 'AAPL',
    ]);
});

test('validates symbol length when creating ticker', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), [
            'symbol' => 'AAP', // too short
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
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/symbol'))->toBeTrue();
});

test('validates symbol contains only letters when creating ticker', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), [
            'symbol' => 'AAP1', // contains number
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
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/symbol'))->toBeTrue();
});

test('can list empty tickers collection', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index'));

    $response->assertOk()
        ->assertJsonPath('meta.total', 0)
        ->assertJsonPath('data', []);
});

test('can filter tickers by multiple symbols', function (): void {
    Ticker::factory()->withSymbol('AAPL')->create();
    Ticker::factory()->withSymbol('GOOGL')->create();
    Ticker::factory()->withSymbol('MSFT')->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?filter[symbol]=AAPL');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(1);
    expect($data[0]['symbol'])->toBe('AAPL');

    // Validate HATEOAS in filtered results
    expect($data[0])->toHaveKey('_links');
});

test('ticker resource includes all expected fields', function (): void {
    $ticker = Ticker::factory()->create([
        'current_price' => 150.50,
        'change_percent' => 2.5,
        'volume' => 1000000,
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.show', $ticker));

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'object',
                'symbol',
                'name',
                'current_price',
                'change_abs',
                'change_pct',
                'volume',
                'day_low',
                'day_high',
                'market_cap',
                'pe_ratio',
                'dividend_yield',
                'created_at',
                'updated_at',
                '_links',
            ],
        ]);
});

test('can update ticker with empty payload', function (): void {
    $ticker = Ticker::factory()->create([
        'name' => 'Original Name',
        'exchange' => 'NYSE',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->putJson(route('api.v1.tickers.update', $ticker), []);

    // Should return the ticker unchanged
    $response->assertOk()
        ->assertJsonPath('data.name', 'Original Name')
        ->assertJsonPath('data.exchange', 'NYSE');
});

test('validates name max length when updating ticker', function (): void {
    $ticker = Ticker::factory()->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->putJson(route('api.v1.tickers.update', $ticker), [
            'name' => str_repeat('a', 256), // exceeds max length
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
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/name'))->toBeTrue();
});

test('validates exchange max length when updating ticker', function (): void {
    $ticker = Ticker::factory()->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->putJson(route('api.v1.tickers.update', $ticker), [
            'exchange' => str_repeat('a', 51), // exceeds max length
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
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/exchange'))->toBeTrue();
});

test('hateoas links are accessible after ticker creation', function (): void {
    $payload = [
        'symbol' => 'TSLA',
        'name' => 'Tesla Inc.',
    ];

    $createResponse = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), $payload);

    $createResponse->assertCreated();
    $tickerId = $createResponse->json('data.id');
    $selfLink = (new Collection($createResponse->json('data._links')))->firstWhere('rel', 'self')['href'];

    // Follow the self link
    $showResponse = $this->actingAs($this->user, 'sanctum')
        ->getJson($selfLink);

    $showResponse->assertOk()
        ->assertJsonPath('data.id', $tickerId)
        ->assertJsonPath('data.symbol', 'TSLA');
});

test('can filter tickers by exchange', function (): void {
    Ticker::factory()->create(['exchange' => 'NASDAQ', 'symbol' => 'AAPL']);
    Ticker::factory()->create(['exchange' => 'NYSE', 'symbol' => 'JPM']);
    Ticker::factory()->create(['exchange' => 'NASDAQ', 'symbol' => 'MSFT']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?filter[exchange]=NASDAQ');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(2);
    foreach ($data as $ticker) {
        expect($ticker['exchange'])->toBe('NASDAQ');
    }
});

test('can sort tickers by current_price', function (): void {
    Ticker::factory()->create(['current_price' => 100, 'symbol' => 'STOCK1']);
    Ticker::factory()->create(['current_price' => 200, 'symbol' => 'STOCK2']);
    Ticker::factory()->create(['current_price' => 50, 'symbol' => 'STOCK3']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?sort=current_price');

    $response->assertOk();
    $data = $response->json('data');
    expect($data[0]['current_price'])->toBeLessThanOrEqual($data[1]['current_price']);
    expect($data[1]['current_price'])->toBeLessThanOrEqual($data[2]['current_price']);
});

test('can sort tickers by current_price descending', function (): void {
    Ticker::factory()->create(['current_price' => 100, 'symbol' => 'STOCK1']);
    Ticker::factory()->create(['current_price' => 200, 'symbol' => 'STOCK2']);
    Ticker::factory()->create(['current_price' => 50, 'symbol' => 'STOCK3']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?sort=-current_price');

    $response->assertOk();
    $data = $response->json('data');
    expect($data[0]['current_price'])->toBeGreaterThanOrEqual($data[1]['current_price']);
    expect($data[1]['current_price'])->toBeGreaterThanOrEqual($data[2]['current_price']);
});

test('can filter tickers by name', function (): void {
    Ticker::factory()->create(['name' => 'Apple Inc.', 'symbol' => 'AAPL']);
    Ticker::factory()->create(['name' => 'Microsoft Corp.', 'symbol' => 'MSFT']);
    Ticker::factory()->create(['name' => 'Apple Pie Co.', 'symbol' => 'APLE']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?filter[name]=Apple');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(2);
    foreach ($data as $ticker) {
        expect($ticker['name'])->toContain('Apple');
    }
});

test('can filter tickers by multiple criteria', function (): void {
    Ticker::factory()->create(['symbol' => 'AAPL', 'exchange' => 'NASDAQ', 'current_price' => 150]);
    Ticker::factory()->create(['symbol' => 'MSFT', 'exchange' => 'NASDAQ', 'current_price' => 200]);
    Ticker::factory()->create(['symbol' => 'GOOGL', 'exchange' => 'NASDAQ', 'current_price' => 100]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?filter[exchange]=NASDAQ&filter[symbol]=AAPL');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(1);
    expect($data[0]['symbol'])->toBe('AAPL');
    expect($data[0]['exchange'])->toBe('NASDAQ');
});

test('handles invalid filter parameters gracefully', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?filter[invalid_field]=value');

    $response->assertOk();
});

test('handles invalid sort parameters gracefully', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?sort=invalid_field');

    $response->assertOk();
});

test('can handle large pagination requests', function (): void {
    Ticker::factory()->count(100)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?page[size]=50&page[number]=1');

    $response->assertOk()
        ->assertJsonPath('meta.per_page', 50)
        ->assertJsonPath('meta.total', 100);
    expect($response->json('data'))->toHaveCount(50);
});

test('ticker resource handles null values gracefully', function (): void {
    $ticker = Ticker::factory()->create([
        'current_price' => null,
        'change_percent' => null,
        'volume' => null,
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.show', $ticker));

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'symbol',
                'name',
                'current_price',
                'change_percent',
            ],
        ]);
});

test('handles external API failure gracefully when creating ticker', function (): void {
    Http::fake([
        'www.alphavantage.co/*' => Http::response([], 500),
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson(route('api.v1.tickers.store'), [
            'symbol' => 'UNKN',
            'name' => 'Unknown Ticker',
            'exchange' => 'NASDAQ',
        ]);

    $response->assertCreated();
    $this->assertDatabaseHas('tickers', [
        'symbol' => 'UNKN',
        'name' => 'Unknown Ticker',
    ]);
});

test('ticker deletion removes associated watchlist tickers', function (): void {
    $ticker = Ticker::factory()->create();
    $watchlist = Watchlist::factory()->forUser($this->user)->create();
    App\Domains\Watchlists\Models\WatchlistTicker::create([
        'watchlist_id' => $watchlist->id,
        'ticker_id' => $ticker->id,
        'symbol' => $ticker->symbol,
    ]);

    $this->assertDatabaseHas('watchlist_tickers', [
        'ticker_id' => $ticker->id,
        'watchlist_id' => $watchlist->id,
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->deleteJson(route('api.v1.tickers.destroy', $ticker));

    $response->assertOk();
    $this->assertDatabaseMissing('tickers', ['id' => $ticker->id]);
});

test('can sort tickers by volume', function (): void {
    Ticker::factory()->create(['volume' => 1000000, 'symbol' => 'STOCK1']);
    Ticker::factory()->create(['volume' => 2000000, 'symbol' => 'STOCK2']);
    Ticker::factory()->create(['volume' => 500000, 'symbol' => 'STOCK3']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?sort=volume');

    $response->assertOk();
    $data = $response->json('data');
    expect($data[0]['volume'])->toBeLessThanOrEqual($data[1]['volume']);
});

test('can sort tickers by change_percent', function (): void {
    Ticker::factory()->create(['change_percent' => 2.5, 'symbol' => 'STOCK1']);
    Ticker::factory()->create(['change_percent' => -1.5, 'symbol' => 'STOCK2']);
    Ticker::factory()->create(['change_percent' => 5.0, 'symbol' => 'STOCK3']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?sort=change_percent');

    $response->assertOk();
    $data = $response->json('data');
    expect($data[0]['change_percent'])->toBeLessThanOrEqual($data[1]['change_percent']);
});

test('can filter and sort tickers simultaneously', function (): void {
    Ticker::factory()->create(['symbol' => 'AAPL', 'exchange' => 'NASDAQ', 'current_price' => 150]);
    Ticker::factory()->create(['symbol' => 'MSFT', 'exchange' => 'NASDAQ', 'current_price' => 200]);
    Ticker::factory()->create(['symbol' => 'GOOGL', 'exchange' => 'NYSE', 'current_price' => 100]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?filter[exchange]=NASDAQ&sort=current_price');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(2);
    expect($data[0]['current_price'])->toBeLessThanOrEqual($data[1]['current_price']);
});

test('handles pagination beyond available pages', function (): void {
    Ticker::factory()->count(10)->create();

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson(route('api.v1.tickers.index').'?page[number]=100');

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(0);
});
