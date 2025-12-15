# Charles Schwab SDK for Laravel

This SDK offers seamless integration with the Charles Schwab Trader API, automatically handling OAuth 2.0 (PKCE) authentication and Market Data API requests.

The architecture follows the **Client, Builder, and Facade** pattern so controllers and services in Laravel stay clean and readable.

## 📦 Installation & Configuration

### 1. Environment variables

Add your Schwab credentials and URLs to the `.env` file (defaults live in `config/schwab.php`).

```env
# Charles Schwab Developer Portal credentials
SCHWAB_CLIENT_ID="YOUR_SCHWAB_CLIENT_ID"
SCHWAB_CLIENT_SECRET="YOUR_SCHWAB_CLIENT_SECRET"

# Redirect URI (must match Schwab's configuration)
SCHWAB_REDIRECT_URI="${APP_URL}/oauth/schwab/callback"

# Default endpoints
SCHWAB_AUTH_URL="https://api.schwab.com/v1/oauth/authorize"
SCHWAB_TOKEN_URL="https://api.schwab.com/v1/oauth/token"
SCHWAB_SCOPE="Trade,MarketData,Account"  # Adjust as needed

# Base URL for Market Data API
SCHWAB_API_BASE_URL="https://api.schwabapi.com/marketdata/v1"
```

### 2. Service provider registration

Register the Service Provider in your Laravel configuration (`config/app.php` or `bootstrap/providers.php` in Laravel 11):

```php
// ...
App\Services\Integrations\CSchwab\CSchwabServiceProvider::class,
// ...
```

## 🔐 Authentication module (OAuth)

The SDK orchestrates the OAuth flow: building the authorization URL, exchanging the authorization code (with PKCE verifier), and refreshing tokens.

### 1. Exchange authorization code for tokens

Use the `SchwabAuthClient` (available via the `CSchwab` Facade) to trade the authorization code plus code verifier for tokens.

```php
use App\Services\Integrations\CSchwab\Facades\CSchwab;
use App\Models\User; // Ensure you have a User model

// In your callback controller (e.g., /oauth/schwab/callback)
$code = $request->input('code');
$codeVerifier = session('code_verifier'); // Retrieve the previously stored verifier

try {
    // Exchange the code for tokens
    $tokenData = CSchwab::exchangeCodeForToken($code, $codeVerifier);

    // Store tokens on the User model
    $user = auth()->user(); // Or fetch the corresponding user
    CSchwab::storeTokens($user, $tokenData);

    // Successful authentication
    return redirect('/dashboard')->with('success', 'Schwab connection established.');
} catch (CSchwabApiException $e) {
    return redirect('/settings')->with('error', 'Authentication error: ' . $e->getMessage());
}
```

### 2. Refresh tokens

The SDK automatically refreshes the access token when a Market Data request detects an almost-expired token. You can also trigger a manual refresh:

```php
// Manually refresh the token if needed
$user = User::find(1);
$success = CSchwab::refreshToken($user);

if ($success) {
    // ...
}
```

## Market Data module usage

Market access happens through the `SchwabMarketClient` (Facade `CSchwab`), which returns specialized *Builders* for each API group.

**Important:** Every market request automatically includes the **Schwab-Client-CorrelId** header and injects the Authorization Bearer token.

### 1. Quotes & price history (`quotes` builder)

Fetch real-time quotes and historical prices.

```php
use App\Services\Integrations\CSchwab\Facades\CSchwab;
use App\Models\User;
use App\Services\Integrations\CSchwab\Builders\QuoteHistoryBuilder;

/** @var User $user */
$user = auth()->user();

/** @var QuoteHistoryBuilder $quotesBuilder */
$quotesBuilder = CSchwab::quotes($user);

// --- 1. Fetch quotes (GET /quotes)

// Request quotes (Equity, Index, and Mutual Fund) with fundamentals
data = $quotesBuilder->getQuotes(
    symbols: ['AAPL', '$SPX', 'AAAHX'],
    fields: 'quote,fundamental',
    indicative: false
);

// --- 2. Fetch price history (GET /pricehistory)
$history = $quotesBuilder->getPriceHistory('TSLA', [
    // Parameters required by the Schwab API
    'periodType' => 'year',
    'frequencyType' => 'daily',
    'frequency' => 1,
    'startDate' => now()->subMonths(6)->timestamp * 1000,
    'endDate' => now()->timestamp * 1000,
]);
```

### 2. Option chains (`options` builder)

Retrieve option chains and expiration dates.

```php
use App\Services\Integrations\CSchwab\Facades\CSchwab;
use App\Services\Integrations\CSchwab\Builders\OptionChainBuilder;

/** @var User $user */
$user = auth()->user();

/** @var OptionChainBuilder $optionsBuilder */
$optionsBuilder = CSchwab::options($user);

// --- 1. Fetch expiration dates (GET /expirationchain)
$expirations = $optionsBuilder->getExpirationChain('AMZN');

// --- 2. Fetch the full option chain (GET /chains)
$chain = $optionsBuilder->getChain(
    symbol: 'AMZN',
    contractType: OptionChainBuilder::CONTRACT_TYPE_CALL, // Builder constants
    additionalParams: [
        'strike' => 3200,
        'strategy' => 'SINGLE',
        'range' => 'ITM',
    ]
);
```
