<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Credenciales de la Aplicación
    |--------------------------------------------------------------------------
    */
    'client_id' => env('SCHWAB_CLIENT_ID'),
    'client_secret' => env('SCHWAB_CLIENT_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | OAuth Endpoints y Configuración
    |--------------------------------------------------------------------------
    | Utiliza los valores por defecto que has proporcionado.
    |--------------------------------------------------------------------------
    */
    'redirect' => env('SCHWAB_REDIRECT_URI', env('APP_URL').'/oauth/schwab/callback'),
    'auth_url' => env('SCHWAB_AUTH_URL', 'https://api.schwab.com/v1/oauth/authorize'),
    'token_url' => env('SCHWAB_TOKEN_URL', 'https://api.schwab.com/v1/oauth/token'),
    'scope' => env('SCHWAB_SCOPE', 'readonly'),

    /*
    |--------------------------------------------------------------------------
    | Base URL de las APIs de Mercado
    |--------------------------------------------------------------------------
    | Se mantiene para el SchwabMarketClient, pero se hace configurable.
    */
    'api_base_url' => env('SCHWAB_API_BASE_URL', 'https://api.schwabapi.com/marketdata/v1'),

    'timeout' => 15,
];
