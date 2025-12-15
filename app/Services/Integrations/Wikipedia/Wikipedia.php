<?php

declare(strict_types=1);

namespace App\Services\Integrations\Wikipedia;

use App\Services\Integrations\Wikipedia\Resources\WikipediaSearchResource;

final class Wikipedia
{
    public function __construct(
        private readonly string $baseUrl = 'https://en.wikipedia.org/w/api.php'
    ) {}

    public function search(string $query): WikipediaSearchResource
    {
        return new WikipediaSearchResource($query, $this->baseUrl);
    }
}
