<?php

declare(strict_types=1);

return [
    'key' => env('ALPHA_VANTAGE_API_KEY', ''),
    'base_url' => env('ALPHA_VANTAGE_BASE_URL', 'https://www.alphavantage.co/query'),
    'timeout' => (int) env('ALPHA_VANTAGE_TIMEOUT', 30),
];
