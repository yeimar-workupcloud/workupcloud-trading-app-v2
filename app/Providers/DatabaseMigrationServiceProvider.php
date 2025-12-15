<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

final class DatabaseMigrationServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $mainPath = database_path('migrations');

        $paths = array_merge(
            [$mainPath],
            File::allDirectories($mainPath)
        );

        $this->loadMigrationsFrom($paths);
    }
}
