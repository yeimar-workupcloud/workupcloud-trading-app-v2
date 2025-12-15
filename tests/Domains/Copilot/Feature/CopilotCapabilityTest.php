<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
});

test('can get copilot capabilities', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/capabilities');

    $response->assertOk()
        ->assertJsonStructure([
            'object',
            'models',
            'features' => [
                'streaming',
                'tool_calling',
                'image_analysis',
            ],
            'tools' => [
                '*' => [
                    'name',
                    'description',
                ],
            ],
            '_links' => [
                'self',
                'chat',
            ],
        ])
        ->assertJsonPath('object', 'copilot.capabilities')
        ->assertJsonPath('features.streaming', true)
        ->assertJsonPath('features.tool_calling', true);
});

test('capabilities include expected models', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/capabilities');

    $response->assertOk();
    $models = $response->json('models');
    expect($models)->toContain('gpt-4o')
        ->and($models)->toContain('claude-3.5-sonnet');
});

test('capabilities include expected tools', function (): void {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/copilot/capabilities');

    $response->assertOk();
    $tools = $response->json('tools');
    $toolNames = collect($tools)->pluck('name')->toArray();
    expect($toolNames)->toContain('generate_insight')
        ->and($toolNames)->toContain('get_quote');
});

test('requires authentication to get capabilities', function (): void {
    $response = $this->getJson('/api/v1/copilot/capabilities');

    $response->assertUnauthorized();
});
