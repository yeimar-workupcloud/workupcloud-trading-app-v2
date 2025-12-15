<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->ticker = Ticker::factory()->withSymbol('AAPL')->create();
});

test('history endpoint returns not implemented', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/tickers/{$this->ticker->symbol}/history");

    $response->assertStatus(501)
        ->assertJson([
            'message' => 'History endpoint not implemented yet',
        ]);
});

test('requires authentication to get history', function (): void {
    $response = $this->getJson("/api/v1/tickers/{$this->ticker->symbol}/history");

    $response->assertUnauthorized();
});
