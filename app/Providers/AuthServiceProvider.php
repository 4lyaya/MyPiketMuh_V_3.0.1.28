<?php

namespace App\Providers;

use App\Services\Auth\AuthenticationService;
use App\Services\Auth\RedirectService;
use App\Services\SessionService;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuthenticationService::class, function ($app) {
            return new AuthenticationService();
        });

        $this->app->singleton(RedirectService::class, function ($app) {
            return new RedirectService();
        });

        $this->app->singleton(SessionService::class, function ($app) {
            return new SessionService();
        });
    }

    public function boot(): void
    {
        //
    }
}
