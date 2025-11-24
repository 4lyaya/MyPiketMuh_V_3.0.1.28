<?php

namespace App\Providers;

use App\Services\ClassroomService;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\ClassroomRepositoryInterface;

class ClassroomServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ClassroomService::class, function ($app) {
            return new ClassroomService(
                $app->make(ClassroomRepositoryInterface::class)
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
