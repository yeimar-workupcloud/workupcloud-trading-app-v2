<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\Facades;

use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\Builders\OptionChainBuilder;
use App\Services\Integrations\CSchwab\Builders\QuoteHistoryBuilder;
use App\Services\Integrations\CSchwab\Clients\SchwabAuthClient;
use App\Services\Integrations\CSchwab\Clients\SchwabMarketClient;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Facade;

/**
 * @method static bool refreshToken(User $user) Refreshes the user's access token. (Delegated to AuthClient)
 * @method static void clearTokens(User $user) Clears the user's tokens. (Delegated to AuthClient)
 * @method static array exchangeCodeForToken(string $code, string $codeVerifier) Exchanges the code for tokens. (Delegated to AuthClient)
 * @method static void storeTokens(User $user, array $tokenData) Stores the tokens for a user. (Delegated to AuthClient)
 * @method static QuoteHistoryBuilder quotes(User $user) Entry point for Quote and Price History requests.
 * @method static OptionChainBuilder options(User $user) Entry point for Option Chain requests.
 * @method static PendingRequest marketInfo(User $user) Entry point for Movers and Market Hours requests.
 *
 * @see SchwabAuthClient
 * @see SchwabMarketClient
 */
final class CSchwab extends Facade
{
    /**
     * Delegates calls not found in SchwabMarketClient to SchwabAuthClient.
     */
    public static function __callStatic($method, $args)
    {
        if (method_exists(SchwabAuthClient::class, $method)) {
            return app(SchwabAuthClient::class)->{$method}(...$args);
        }

        return parent::__callStatic($method, $args);
    }

    protected static function getFacadeAccessor(): string
    {
        return SchwabMarketClient::class;
    }
}
