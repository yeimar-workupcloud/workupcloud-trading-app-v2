<?php

declare(strict_types=1);

use App\Services\Integrations\Perplexity\ChatBuilder;
use App\Services\Integrations\Perplexity\PerplexityClient;
use Illuminate\Support\Facades\Http;

test('can initiate chat builder', function () {
    $client = new PerplexityClient('test-key', 'https://api.perplexity.ai', 30);
    expect($client->model('sonar-pro'))->toBeInstanceOf(ChatBuilder::class);
});

test('simple chat shortcut works', function () {
    Http::fake([
        'https://api.perplexity.ai/chat/completions' => Http::response([
            'choices' => [
                ['message' => ['content' => 'Hello world']],
            ],
        ]),
    ]);

    $client = new PerplexityClient('test-key', 'https://api.perplexity.ai', 30);

    $response = $client->chat('Hello');
    expect($response)->toBe('Hello world');
});

test('client can use fake', function () {
    $client = new PerplexityClient('test-key', 'https://api.perplexity.ai', 30);
    $client->fake([
        'chat/completions' => Http::response(['foo' => 'bar']),
    ]);

    $response = Http::post('https://api.perplexity.ai/chat/completions');
    expect($response->json())->toBe(['foo' => 'bar']);
});
