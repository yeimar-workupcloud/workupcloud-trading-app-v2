<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('executes a valid copilot command', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/copilot/commands', [
        'command' => 'deep_analysis',
        'ticker' => 'AAPL',
        'parameters' => ['focus' => 'technical'],
    ]);

    $response->assertOk()
        ->assertJson([
            'status' => 'executed',
            'command' => 'deep_analysis',
        ]);
});

it('validates missing command', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/copilot/commands', [
        'ticker' => 'AAPL',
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
        ]);

    $json = $response->json();
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/command'))->toBeTrue();
});

it('validates invalid command', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/copilot/commands', [
        'command' => 'invalid_command',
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
        ]);

    $json = $response->json();
    expect(collect($json['error']['details'])->contains(fn ($detail) => $detail['source']['pointer'] === '/command'))->toBeTrue();
});

it('requires authentication', function (): void {
    $response = $this->postJson('/api/v1/copilot/commands', [
        'command' => 'market_scan',
    ]);

    $response->assertUnauthorized();
});
