<?php

declare(strict_types=1);

use App\Services\Integrations\Wikipedia\Builders\SearchBuilder;
use App\Services\Integrations\Wikipedia\Exceptions\WikipediaApiException;
use Illuminate\Support\Facades\Http;

test('can perform text search', function () {
    Http::fake([
        'https://en.wikipedia.org/w/api.php*' => Http::response([
            'query' => [
                'search' => [['title' => 'Result 1']],
            ],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://en.wikipedia.org/w/api.php');
    $builder = new SearchBuilder($pendingRequest);

    $results = $builder->text('query');

    expect($results)->toHaveCount(1)
        ->and($results[0]['title'])->toBe('Result 1');

    Http::assertSent(function ($request) {
        $url = $request->url();
        $parsedUrl = parse_url($url);
        parse_str($parsedUrl['query'] ?? '', $params);

        return str_contains($url, 'https://en.wikipedia.org/w/api.php') &&
               isset($params['list']) && $params['list'] === 'search' &&
               isset($params['srsearch']) && $params['srsearch'] === 'query' &&
               isset($params['srlimit']) && $params['srlimit'] === '10';
    });
});

test('can get summary', function () {
    Http::fake([
        'https://en.wikipedia.org/w/api.php*' => Http::response([
            'query' => [
                'pages' => [['extract' => 'Summary text']],
            ],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://en.wikipedia.org/w/api.php');
    $builder = new SearchBuilder($pendingRequest);

    $summary = $builder->summary('Title');

    expect($summary)->toBe('Summary text');

    Http::assertSent(function ($request) {
        // Use str_contains because param order might vary
        return str_contains($request->url(), 'prop=extracts') &&
               str_contains($request->url(), 'titles=Title');
    });
});

test('returns null for missing summary', function () {
    Http::fake([
        'https://en.wikipedia.org/w/api.php*' => Http::response([
            'query' => [
                'pages' => [['missing' => true]],
            ],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://en.wikipedia.org/w/api.php');
    $builder = new SearchBuilder($pendingRequest);

    $summary = $builder->summary('Title');

    expect($summary)->toBeNull();
});

test('handles api errors', function () {
    Http::fake([
        'https://en.wikipedia.org/w/api.php*' => Http::response([
            'error' => ['info' => 'Search failed'],
        ]),
    ]);

    $pendingRequest = Http::baseUrl('https://en.wikipedia.org/w/api.php');
    $builder = new SearchBuilder($pendingRequest);

    $builder->text('query');
})->throws(WikipediaApiException::class, 'Search failed');
