<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Actions;

use Illuminate\Support\Str;
use Random\RandomException;

final class GenerateSchwabAuthUrlAction
{
    /**
     * @return array{url: string, state: string, verifier: string}
     *
     * @throws RandomException
     */
    public function execute(): array
    {
        // Generate CSRF protection state token
        $state = Str::random(40);

        // Generate PKCE code verifier and challenge (URL-safe base64 without padding)
        $codeVerifier = mb_rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $codeChallenge = mb_rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');

        // Build authorization URL with required OAuth parameters
        $query = http_build_query([
            'client_id' => config('schwab.client_id'),
            'redirect_uri' => config('schwab.redirect'),
            'response_type' => 'code',
            'scope' => config('schwab.scope'),
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
        ]);

        $authUrl = config('schwab.auth_url');

        return [
            'url' => $authUrl.'?'.$query,
            'state' => $state,
            'verifier' => $codeVerifier,
        ];
    }
}
