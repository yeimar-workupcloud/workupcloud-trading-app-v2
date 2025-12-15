<?php

declare(strict_types=1);

namespace App\Services\Integrations\Perplexity\Facades;

use App\Services\Integrations\Perplexity\ChatBuilder;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Facade;
use #[Deprecated]

/**
 * @method static ChatBuilder model(string $modelName)
 * @method static ChatBuilder system(string $message)
 * @method static string chat(string $prompt)
 * @method static Factory fake(array $responses = [])
 *
 * @see PerplexityClient
 * @deprecated This facade is deprecated. Use the Prism SDK integration (`Prism\Prism\Facades\Prism`) instead.
 */
final class Perplexity extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'perplexity.client';
    }
}
