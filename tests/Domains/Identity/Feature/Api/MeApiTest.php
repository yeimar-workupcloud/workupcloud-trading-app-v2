<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can get authenticated user information', function (): void {
    $user = User::factory()->create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);

    $response = $this->actingAs($user, 'sanctum')
        ->getJson(route('api.v1.auth.me'));

    $response->assertOk()
        ->assertJson([
            'data' => [
                'id' => $user->id,
                'name' => 'John Doe',
                'email' => 'john@example.com',
            ],
        ])
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'email_verified_at',
                'created_at',
                'updated_at',
            ],
        ]);
});

test('requires authentication to get user information', function (): void {
    $response = $this->getJson(route('api.v1.auth.me'));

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

test('returns current authenticated user only', function (): void {
    $user1 = User::factory()->create(['email' => 'user1@example.com']);
    $user2 = User::factory()->create(['email' => 'user2@example.com']);

    $response = $this->actingAs($user1, 'sanctum')
        ->getJson(route('api.v1.auth.me'));

    $response->assertOk()
        ->assertJsonPath('data.email', 'user1@example.com')
        ->assertJsonMissing(['email' => 'user2@example.com']);
});

test('user information includes email verification status', function (): void {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user, 'sanctum')
        ->getJson(route('api.v1.auth.me'));

    $response->assertOk()
        ->assertJsonPath('data.email_verified_at', fn ($value): bool => $value !== null);
});

test('user information excludes sensitive data', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')
        ->getJson(route('api.v1.auth.me'));

    $response->assertOk()
        ->assertJsonMissing(['password'])
        ->assertJsonMissing(['remember_token'])
        ->assertJsonMissing(['schwab_access_token'])
        ->assertJsonMissing(['schwab_refresh_token']);
});
