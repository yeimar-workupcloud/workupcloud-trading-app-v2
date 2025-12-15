<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\Clients\SchwabAuthClient;
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    Config::set('schwab.token_url', 'https://api.schwab.com/v1/oauth/token');
    Config::set('schwab.client_id', 'test-client-id');
    Config::set('schwab.client_secret', 'test-client-secret');
    Config::set('schwab.redirect', 'https://example.com/callback');

    $this->client = new SchwabAuthClient;
});

test('can exchange code for token', function () {
    Http::fake([
        'https://api.schwab.com/v1/oauth/token' => Http::response([
            'access_token' => 'access-token-123',
            'refresh_token' => 'refresh-token-123',
            'expires_in' => 1800,
        ]),
    ]);

    $response = $this->client->exchangeCodeForToken('auth-code', 'verifier');

    expect($response)->toHaveKey('access_token', 'access-token-123');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.schwab.com/v1/oauth/token' &&
               $request['grant_type'] === 'authorization_code';
    });
});

test('throws exception on failed token exchange', function () {
    Http::fake([
        'https://api.schwab.com/v1/oauth/token' => Http::response([], 400),
    ]);

    $this->client->exchangeCodeForToken('bad-code', 'verifier');
})->throws(CSchwabApiException::class);

test('can store tokens', function () {
    $user = User::factory()->create();

    $this->client->storeTokens($user, [
        'access_token' => 'access-token',
        'refresh_token' => 'refresh-token',
        'expires_in' => 1800,
    ]);

    $user->refresh();
    expect($user->getSchwabAccessToken())->toBe('access-token');
    expect($user->getSchwabRefreshToken())->toBe('refresh-token');
});
