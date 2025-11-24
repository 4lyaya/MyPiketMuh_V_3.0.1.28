<?php

namespace App\Providers;

use App\Services\AbsenceService;
use App\Services\PermissionService;
use Illuminate\Support\ServiceProvider;

class AbsenceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AbsenceService::class, function ($app) {
            return new AbsenceService();
        });

        $this->app->singleton(PermissionService::class, function ($app) {
            return new PermissionService();
        });
    }

    public function boot(): void
    {
        //
    }
}
