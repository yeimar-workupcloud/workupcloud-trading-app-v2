<?php

declare(strict_types=1);

namespace App\Domains\Shared\Providers;

use App\Domains\Shared\Support\CustomQueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\ServiceProvider;
use ReflectionException;

final class MixinsServiceProvider extends ServiceProvider
{
    public function register(): void {}

    /**
     * @throws ReflectionException
     */
    public function boot(): void
    {
        Builder::mixin(new CustomQueryBuilder);
    }
}
