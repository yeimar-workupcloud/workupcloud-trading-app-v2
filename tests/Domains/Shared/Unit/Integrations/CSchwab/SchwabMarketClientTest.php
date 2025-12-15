<?php

declare(strict_types=1);

use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\Builders\OptionChainBuilder;
use App\Services\Integrations\CSchwab\Builders\QuoteHistoryBuilder;
use App\Services\Integrations\CSchwab\Clients\SchwabAuthClient;
use App\Services\Integrations\CSchwab\Clients\SchwabMarketClient;
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    Config::set('schwab.api_base_url', 'https://api.schwabapi.com/marketdata/v1');
    Config::set('schwab.timeout', 10);
    Config::set('schwab.token_url', 'https://api.schwab.com/v1/oauth/token');
    Config::set('schwab.client_id', 'id');
    Config::set('schwab.client_secret', 'secret');

    $this->authClient = new SchwabAuthClient;
    $this->client = new SchwabMarketClient($this->authClient);
});

test('quotes builder is returned with valid token', function () {
    $user = User::factory()->create([
        'schwab_access_token' => encrypt('valid-token'),
        'schwab_token_expires_at' => now()->addHour(),
    ]);

    $builder = $this->client->quotes($user);
    expect($builder)->toBeInstanceOf(QuoteHistoryBuilder::class);
});

test('options builder is returned with valid token', function () {
    $user = User::factory()->create([
        'schwab_access_token' => encrypt('valid-token'),
        'schwab_token_expires_at' => now()->addHour(),
    ]);

    $builder = $this->client->options($user);
    expect($builder)->toBeInstanceOf(OptionChainBuilder::class);
});

test('throws exception if auth required and refresh fails', function () {
    $user = User::factory()->create([
        'schwab_token_expires_at' => now()->subHour(),
        'schwab_refresh_token' => encrypt('bad-refresh'),
    ]);

    Http::fake([
        'https://api.schwab.com/v1/oauth/token' => Http::response([], 400),
    ]);

    $this->client->quotes($user);
})->throws(CSchwabApiException::class, 'Authentication required');

test('refreshes token if expiring soon', function () {
    $user = User::factory()->create([
        'schwab_access_token' => encrypt('old-token'),
        'schwab_refresh_token' => encrypt('refresh-token'),
        'schwab_token_expires_at' => now()->addMinutes(2),
    ]);

    Http::fake([
        'https://api.schwab.com/v1/oauth/token' => Http::response([
            'access_token' => 'new-token',
            'refresh_token' => 'new-refresh-token',
            'expires_in' => 1800,
        ]),
    ]);

    $builder = $this->client->quotes($user);
    expect($builder)->toBeInstanceOf(QuoteHistoryBuilder::class);

    $user->refresh();
    expect($user->getSchwabAccessToken())->toBe('new-token');
});
