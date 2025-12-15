<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\Clients;

use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\Builders\OptionChainBuilder;
use App\Services\Integrations\CSchwab\Builders\QuoteHistoryBuilder;
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

// Using Laravel Str helper for UUID generation

/**
 * Orchestrates API calls, handles token validation/refresh, and ensures
 * mandatory headers are present.
 */
final readonly class SchwabMarketClient
{
    public function __construct(
        private SchwabAuthClient $authClient
    ) {}

    /**
     * Entry point for Quote and Price History requests.
     *
     * @throws CSchwabApiException
     */
    public function quotes(User $user): QuoteHistoryBuilder
    {
        return new QuoteHistoryBuilder($this->buildAuthenticatedRequest($user));
    }

    /**
     * Entry point for Option Chain requests.
     *
     * @throws CSchwabApiException
     */
    public function options(User $user): OptionChainBuilder
    {
        return new OptionChainBuilder($this->buildAuthenticatedRequest($user));
    }

    /**
     * Entry point for Movers and Market Hours requests.
     */
    public function marketInfo(User $user): PendingRequest
    {
        // For simple calls, we return the PendingRequest directly, but authenticated
        return $this->buildAuthenticatedRequest($user);
    }

    /**
     * Builds the authenticated HTTP request, including token validation
     * and the mandatory Schwab-Client-CorrelId header.
     *
     * @throws CSchwabApiException
     */
    private function buildAuthenticatedRequest(User $user): PendingRequest
    {
        // 1. Verify and refresh token if necessary
        if ($user->schwab_token_expires_at && $user->schwab_token_expires_at->lt(now()->addMinutes(5))) {
            $refreshed = $this->authClient->refreshToken($user);

            if (! $refreshed) {
                throw CSchwabApiException::authRequired();
            }
        }

        // 2. Ensure a valid access token exists
        if (! $user->schwab_access_token) {
            throw CSchwabApiException::authRequired();
        }

        // 3. Create the authenticated request
        return Http::baseUrl(config('schwab.api_base_url'))
            ->timeout(config('schwab.timeout'))
            ->withToken(decrypt($user->schwab_access_token))
            ->withHeaders([
                'Schwab-Client-CorrelId' => (string) Str::uuid(),
            ])
            ->acceptJson()
            ->throw(function ($response, $e) {
                // Catch HTTP errors (4xx, 5xx) and throw our typed exception
                throw CSchwabApiException::fromHttpStatus($response->status());
            });
    }
}
