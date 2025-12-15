<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'alpha_vantage' => [
        'key' => env('ALPHA_VANTAGE_API_KEY'),
    ],
    'schwab' => [
        'client_id' => env('SCHWAB_CLIENT_ID'),
        'client_secret' => env('SCHWAB_CLIENT_SECRET'),
        'redirect' => env('SCHWAB_REDIRECT_URI', env('APP_URL').'/oauth/schwab/callback'),
        'auth_url' => env('SCHWAB_AUTH_URL', 'https://api.schwab.com/v1/oauth/authorize'),
        'token_url' => env('SCHWAB_TOKEN_URL', 'https://api.schwab.com/v1/oauth/token'),
        'scope' => env('SCHWAB_SCOPE', 'readonly'),
    ],

    'perplexity' => [
        'api_key' => env('PERPLEXITY_API_KEY'),
    ],

    'finnhub' => [
        'api_key' => env('FINNHUB_API_KEY'),
    ],
];
