<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\Clients;

use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\DTOs\SchwabTokenData; // Add this use statement
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final readonly class SchwabAuthClient
{
    /**
     * @var string The base URL for the token request.
     */
    private string $tokenUrl;

    public function __construct()
    {
        $this->tokenUrl = config('schwab.token_url');
    }

    /**
     * Exchanges the authorization code for an access token.
     * Schwab uses the PKCE standard for this exchange.
     *
     * @throws CSchwabApiException
     */
    public function exchangeCodeForToken(string $code, string $codeVerifier): SchwabTokenData
    {
        $response = Http::asForm()
            ->withHeaders([
                // Client credentials are sent in the Basic Auth header
                'Authorization' => 'Basic '.base64_encode(
                    config('schwab.client_id').':'.config('schwab.client_secret')
                ),
            ])
            ->post($this->tokenUrl, [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => config('schwab.redirect'),
                'code_verifier' => $codeVerifier,
            ]);

        if (! $response->successful()) {
            Log::error('Schwab OAuth token exchange failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new CSchwabApiException('Failed to exchange authorization code for token.');
        }

        return SchwabTokenData::fromArray($response->json());
    }

    /**
     * Stores OAuth tokens for a user in the database.
     */
    public function storeTokens(User $user, array $tokenData): void
    {
        $user->update([
            'schwab_access_token' => encrypt($tokenData['access_token']),
            'schwab_refresh_token' => encrypt($tokenData['refresh_token'] ?? null),
            'schwab_token_expires_at' => now()->addSeconds($tokenData['expires_in']),
        ]);
    }

    /**
     * Refreshes the access token using the refresh token.
     */
    public function refreshToken(User $user): bool
    {
        if (! $user->schwab_refresh_token) {
            return false;
        }

        try {
            $refreshToken = decrypt($user->schwab_refresh_token);

            $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => 'Basic '.base64_encode(
                        config('schwab.client_id').':'.config('schwab.client_secret')
                    ),
                ])
                ->post($this->tokenUrl, [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refreshToken,
                ]);

            if (! $response->successful()) {
                Log::error('Schwab token refresh failed', ['status' => $response->status(), 'body' => $response->body()]);
                $this->clearTokens($user);

                return false;
            }

            $tokenData = $response->json();
            $this->storeTokens($user, $tokenData);

            return true;
        } catch (Exception $e) {
            Log::error('Schwab token refresh error: '.$e->getMessage());
            $this->clearTokens($user);

            return false;
        }
    }

    /**
     * Clears a user's OAuth tokens (logout).
     */
    public function clearTokens(User $user): void
    {
        $user->update([
            'schwab_access_token' => null,
            'schwab_refresh_token' => null,
            'schwab_token_expires_at' => null,
        ]);
    }
}
