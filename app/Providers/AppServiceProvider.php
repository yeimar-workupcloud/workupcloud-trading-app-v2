<?php

namespace App\Providers;

use App\Domains\Alerts\Models\Alert;
use App\Domains\Alerts\Policies\AlertPolicy;
use App\Domains\Identity\User\Models\PersonalAccessToken;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        Gate::policy(Alert::class, AlertPolicy::class);
    }
}
