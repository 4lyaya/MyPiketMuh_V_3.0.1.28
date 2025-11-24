<?php

namespace App\Services\Auth\Strategies;

class GuruRedirectStrategy implements RedirectStrategyInterface
{
    public function getRedirectUrl(): string
    {
        return route('guru.dashboard');
    }

    public function getSuccessMessage(): string
    {
        return 'Selamat datang Guru!';
    }
}
