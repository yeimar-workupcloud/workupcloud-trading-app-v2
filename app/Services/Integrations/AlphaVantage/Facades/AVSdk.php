<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \App\Services\Integrations\AlphaVantage\Resources\AlphaVantageStockResource stock(string $symbol)
 */
final class AVSdk extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'alpha_vantage';
    }
}
