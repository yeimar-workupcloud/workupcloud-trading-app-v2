<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \App\Services\Integrations\Finnhub\Resources\FinnhubStockResource stock(string $symbol)
 */
final class Finnhub extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'finnhub';
    }
}
