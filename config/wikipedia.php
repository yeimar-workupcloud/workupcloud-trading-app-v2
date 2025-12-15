<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Wikipedia API Base URL and Language
    |--------------------------------------------------------------------------
    |
    | Base URL for all requests to the MediaWiki API. By default, we use
    | the English version (en.wikipedia.org). You can change this to point
    | to any other Wikipedia domain.
    |
    */
    'base_url' => env('WIKIPEDIA_API_BASE_URL', 'https://en.wikipedia.org/w/api.php'),

    'timeout' => 10,
];
