<?php

declare(strict_types=1);

namespace App\Services\Integrations\Wikipedia\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \App\Services\Integrations\Wikipedia\Resources\WikipediaSearchResource search(string $query)
 */
final class Wikipedia extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'wikipedia';
    }
}
