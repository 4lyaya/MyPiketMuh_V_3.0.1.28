<?php

namespace App\Services\Auth\Strategies;

class AdminRedirectStrategy implements RedirectStrategyInterface
{
    public function getRedirectUrl(): string
    {
        return route('admin.dashboard');
    }

    public function getSuccessMessage(): string
    {
        return 'Selamat datang Admin!';
    }
}
