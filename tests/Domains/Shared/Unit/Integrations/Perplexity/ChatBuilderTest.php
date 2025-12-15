<?php

declare(strict_types=1);

use App\Services\Integrations\Perplexity\ChatBuilder;
use App\Services\Integrations\Perplexity\Exceptions\PerplexityApiException;
use Illuminate\Support\Facades\Http;

test('can build and send chat request', function () {
    Http::fake([
        'https://api.perplexity.ai/chat/completions' => Http::response([
            'choices' => [
                ['message' => ['content' => 'AI Response']],
            ],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.perplexity.ai');
    $builder = new ChatBuilder($pendingRequest);

    $response = $builder->model('test-model')
        ->system('System prompt')
        ->message('user', 'User message')
        ->ask('Final prompt');

    expect($response)->toBe('AI Response');

    Http::assertSent(function ($request) {
        $data = $request->data();

        return $request->url() === 'https://api.perplexity.ai/chat/completions' &&
               $data['model'] === 'test-model' &&
               $data['messages'][0]['role'] === 'system' &&
               $data['messages'][2]['content'] === 'Final prompt';
    });
});

test('handles api errors', function () {
    Http::fake([
        'https://api.perplexity.ai/chat/completions' => Http::response([
            'error' => ['message' => 'Rate limit exceeded'],
        ], 429),
    ]);

    $pendingRequest = Http::baseUrl('https://api.perplexity.ai');
    $builder = new ChatBuilder($pendingRequest);

    $builder->ask('Hello');
})->throws(PerplexityApiException::class, 'Rate limit exceeded');

test('can get full response', function () {
    Http::fake([
        'https://api.perplexity.ai/chat/completions' => Http::response([
            'id' => '123',
            'choices' => [],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://api.perplexity.ai');
    $builder = new ChatBuilder($pendingRequest);

    $response = $builder->get('Hello');

    expect($response->successful())->toBeTrue();
    expect($response->json('id'))->toBe('123');
});
