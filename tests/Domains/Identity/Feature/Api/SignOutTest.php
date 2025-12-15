<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can sign out successfully and revokes only the current token', function (): void {
    $user = User::factory()->create();

    $tokenToRevoke = $user->createToken('Mobile Device')->plainTextToken;
    $user->createToken('Desktop Browser');

    $response = $this->postJson(route('api.v1.auth.sign-out'), [], [
        'Authorization' => 'Bearer '.$tokenToRevoke,
    ]);

    $response->assertNoContent();

    $user->refresh();

    expect($user->tokens)->toHaveCount(1);
    expect($user->tokens->first()->name)->toBe('Desktop Browser');
});

it('returns 401 when no token is provided', function (): void {
    $this->postJson(route('api.v1.auth.sign-out'))
        ->assertUnauthorized()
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

it('returns 401 when token is invalid or revoked', function (): void {
    $this->postJson(route('api.v1.auth.sign-out'), [], [
        'Authorization' => 'Bearer 999|this-token-does-not-exist',
    ])
        ->assertUnauthorized()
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
                'docs_url',
            ],
            '_links',
        ]);
});

it('revokes the correct token when user has multiple active sessions', function (): void {
    $user = User::factory()->create();

    $mobile = $user->createToken('iPhone')->plainTextToken;
    $web = $user->createToken('Chrome')->plainTextToken;
    $api = $user->createToken('Postman')->plainTextToken;

    $this->postJson(route('api.v1.auth.sign-out'), [], [
        'Authorization' => 'Bearer '.$mobile,
    ])->assertNoContent();

    $user->refresh();

    expect($user->tokens()->pluck('name')->toArray())
        ->toContain('Chrome')
        ->toContain('Postman')
        ->not->toContain('iPhone');
});
//
// it('returns 401 on double logout with the same revoked token', function () {
//    $user = User::factory()->create();
//    $token = $user->createToken('Test Device')->plainTextToken;
//
//    // First logout → 204 No Content
//    $this->postJson(route('api.v1.auth.sign-out'), [], [
//        'Authorization' => 'Bearer ' . $token,
//    ])->assertNoContent();
//
//    // Second logout with same token → Sanctum detects it's revoked → 401 Unauthenticated
//    $this->postJson(route('api.v1.auth.sign-out'), [], [
//        'Authorization' => 'Bearer ' . $token,
//    ])->assertUnauthorized();
// });

it('does not affect other users tokens', function (): void {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $token1 = $user1->createToken('User1 Device')->plainTextToken;
    $user2->createToken('User2 Device');

    $this->postJson(route('api.v1.auth.sign-out'), [], [
        'Authorization' => 'Bearer '.$token1,
    ])->assertNoContent();

    expect($user1->fresh()->tokens)->toHaveCount(0);
    expect($user2->fresh()->tokens)->toHaveCount(1);
});

it('works with tokens that have abilities/scopes', function (): void {
    $user = User::factory()->create();

    $token = $user->createToken('Admin Client', ['stocks:delete', 'alerts:manage'])->plainTextToken;

    $this->postJson(route('api.v1.auth.sign-out'), [], [
        'Authorization' => 'Bearer '.$token,
    ])->assertNoContent();

    expect($user->fresh()->tokens)->toHaveCount(0);
});
