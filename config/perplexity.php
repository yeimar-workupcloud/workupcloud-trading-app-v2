<?php

return [
    'api_key' => env('PERPLEXITY_API_KEY'),
    'base_url' => env('PERPLEXITY_BASE_URL', 'https://api.perplexity.ai'),
    'timeout' => env('PERPLEXITY_TIMEOUT', 30),
];
