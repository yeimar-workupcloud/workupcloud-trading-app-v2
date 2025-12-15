<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('can sign in successfully with valid credentials', function (): void {
    $password = 'MyP@ssw0rd123!';
    $user = User::factory()->create([
        'email' => 'john.doe@example.com',
        'password' => Hash::make($password),
    ]);

    $response = $this->postJson(route('api.v1.auth.sign-in'), [
        'email' => 'john.doe@example.com',
        'password' => $password,
    ]);

    $response->assertOk()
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

    expect($user->fresh()->tokens)->toHaveCount(1);
    $tokenName = $user->tokens->first()->name;
    expect($tokenName)->toBe('API Token for john.doe@example.com');

    $token = $response->json('data.token.value');
    expect($token)->toBeString()->not->toBeEmpty();
});

it('returns validation errors when credentials are invalid', function (): void {
    User::factory()->create([
        'email' => 'valid@example.com',
        'password' => Hash::make('Correct123!'),
    ]);

    $response = $this->postJson(route('api.v1.auth.sign-in'), [
        'email' => 'valid@example.com',
        'password' => 'WrongPassword!',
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

    $details = $response->json('error.details');
    $messages = (new Collection($details))->pluck('title');

    expect($messages)->toContain('The provided credentials are incorrect.');
});

it('fails when email is not registered', function (): void {
    $response = $this->postJson(route('api.v1.auth.sign-in'), [
        'email' => 'nonexistent@example.com',
        'password' => 'AnyPassword123!',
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

it('fails when required fields are missing', function (): void {
    $response = $this->postJson(route('api.v1.auth.sign-in'), []);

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
            fn ($pointers): bool => in_array('/email', $pointers, true) && in_array('/password', $pointers, true)
        );
});

it('fails when email format is invalid', function (): void {
    $response = $this->postJson(route('api.v1.auth.sign-in'), [
        'email' => 'not-an-email',
        'password' => 'ValidPass123!',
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
            fn ($pointers): bool => in_array('/email', $pointers, true)
        );
});
