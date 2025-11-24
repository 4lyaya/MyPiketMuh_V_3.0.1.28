<?php

namespace App\Providers;

use App\Services\TeacherService;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\TeacherRepositoryInterface;

class TeacherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TeacherService::class, function ($app) {
            return new TeacherService(
                $app->make(TeacherRepositoryInterface::class)
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
