<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;

uses(RefreshDatabase::class);

it('can register a new user successfully', function (): void {
    $payload = [
        'name' => 'John Doe',
        'email' => 'john.doe@gmail.com',
        'password' => 'The@Password123',
        'password_confirmation' => 'The@Password123',
    ];

    $response = $this->postJson(route('api.v1.auth.sign-up'), $payload);

    $response->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'token' => [
                    'value',
                    'type',
                    'abilities',
                ],
                'created_at',
                'updated_at',
                '_links' => [
                    'self',
                    'watchlists',
                    'alerts',
                    'sign-out',
                    'sign-up',
                    'sign-in',
                ],
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'john.doe@gmail.com',
        'name' => 'John Doe',
    ]);

    $user = User::whereEmail('john.doe@gmail.com')->firstOrFail();
    expect($user->tokens)->toHaveCount(1)
        ->and($user->tokens->first()->name)
        ->toBe('API Token for john.doe@gmail.com');
});

it('returns structured validation errors when data is invalid', function (): void {
    $response = $this->postJson(route('api.v1.auth.sign-up'), [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'weak',
        'password_confirmation' => 'different',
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
});

it('fails when name is missing', function (): void {
    $response = $this->postJson(route('api.v1.auth.sign-up'), [
        'name' => null,
        'email' => 'test@example.com',
        'password' => 'Valid@123Pass',
        'password_confirmation' => 'Valid@123Pass',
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
                'docs_url',
                'details' => [
                    '*' => ['code', 'title', 'source' => ['pointer']],
                ],
            ],
            '_links',
        ])
        ->assertJsonPath(
            'error.details.*.source.pointer',
            fn (array $pointers): bool => in_array('/name', $pointers)
        )
        ->assertJsonPath(
            'error.details.*.title',
            fn (array $titles): bool => str_contains(implode(' ', $titles), 'name')
        );
});

it('fails when email is already taken', function (): void {
    User::factory()->create(['email' => 'taken@example.com']);

    $response = $this->postJson(route('api.v1.auth.sign-up'), [
        'name' => 'Test User',
        'email' => 'taken@example.com',
        'password' => 'Valid@123Pass',
        'password_confirmation' => 'Valid@123Pass',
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
        ->assertJsonPath(
            'error.details.*.source.pointer',
            fn (array $pointers): bool => in_array('/email', $pointers)
        )
        ->assertJsonFragment([
            'title' => 'This email is already registered.',
        ]);
});

it('enforces strong password rules and matching confirmation', function (): void {
    $response = $this->postJson(route('api.v1.auth.sign-up'), [
        'name' => 'Weak User',
        'email' => 'weak@example.com',
        'password' => 'password123',     // no uppercase, no symbol
        'password_confirmation' => 'otherpass123',   // doesn't match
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

    $details = $response->json('error.details');

    $passwordErrors = (new Collection($details))
        ->filter(fn ($error): bool => $error['source']['pointer'] === '/password')
        ->pluck('title');

    expect($passwordErrors)->toContain('The password confirmation does not match.')
        ->and($passwordErrors)->toContain('The password field must contain at least one uppercase and one lowercase letter.')
        ->and($passwordErrors)->toContain('The password field must contain at least one symbol.')
        ->and($passwordErrors)->not->toContain('The password field must be at least 8 characters.');
});
