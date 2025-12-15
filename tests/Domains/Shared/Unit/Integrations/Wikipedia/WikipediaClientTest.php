<?php

declare(strict_types=1);

use App\Services\Integrations\Wikipedia\Builders\SearchBuilder;
use App\Services\Integrations\Wikipedia\WikipediaClient;

test('can initiate search builder', function () {
    $client = new WikipediaClient('https://en.wikipedia.org/w/api.php', 10);
    expect($client->search())->toBeInstanceOf(SearchBuilder::class);
});
