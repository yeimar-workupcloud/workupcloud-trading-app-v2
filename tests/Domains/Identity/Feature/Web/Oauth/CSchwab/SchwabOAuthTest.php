<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\Clients\SchwabAuthClient;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('oauth page shows correct connection status', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/settings/oauth');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('settings/OAuth')
        ->has('schwab_connected')
        ->where('schwab_connected', false)
    );
});

test('oauth page shows connected when user has tokens', function (): void {
    $user = User::factory()->create([
        'schwab_access_token' => encrypt('test_access_token'),
        'schwab_refresh_token' => encrypt('test_refresh_token'),
        'schwab_token_expires_at' => now()->addHour(),
    ]);

    $response = $this->actingAs($user)->get('/settings/oauth');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('settings/OAuth')
        ->where('schwab_connected', true)
    );
});

test('user can disconnect schwab account', function (): void {
    $user = User::factory()->create([
        'schwab_access_token' => encrypt('test_access_token'),
        'schwab_refresh_token' => encrypt('test_refresh_token'),
        'schwab_token_expires_at' => now()->addHour(),
    ]);

    $response = $this->actingAs($user)->delete('/oauth/schwab/disconnect');

    $response->assertRedirect('/settings/oauth');
    $response->assertSessionHas('success', 'Successfully disconnected from Charles Schwab.');

    $user->refresh();
    expect($user->schwab_access_token)->toBeNull();
    expect($user->schwab_refresh_token)->toBeNull();
    expect($user->schwab_token_expires_at)->toBeNull();
});

test('schwab oauth service can store tokens', function (): void {
    $user = User::factory()->create();
    $service = new SchwabAuthClient;

    $tokenData = [
        'access_token' => 'test_access_token',
        'refresh_token' => 'test_refresh_token',
        'expires_in' => 3600,
    ];

    $service->storeTokens($user, $tokenData);

    $user->refresh();
    expect($user->schwab_access_token)->not->toBeNull();
    expect($user->schwab_refresh_token)->not->toBeNull();
    expect($user->schwab_token_expires_at)->not->toBeNull();
    expect($user->getSchwabAccessToken())->toEqual('test_access_token');
    expect($user->getSchwabRefreshToken())->toEqual('test_refresh_token');
});

test('has schwab connection returns correct status', function (): void {
    $user = User::factory()->create();
    expect($user->hasSchwabConnection())->toBeFalse();

    $user->update([
        'schwab_access_token' => encrypt('test_access_token'),
        'schwab_refresh_token' => encrypt('test_refresh_token'),
        'schwab_token_expires_at' => now()->addHour(),
    ]);

    expect($user->hasSchwabConnection())->toBeTrue();

    // Test expired token
    $user->update([
        'schwab_token_expires_at' => now()->subHour(),
    ]);

    expect($user->hasSchwabConnection())->toBeFalse();
});
