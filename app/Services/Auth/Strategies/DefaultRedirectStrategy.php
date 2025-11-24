<?php

namespace App\Services\Auth\Strategies;

class DefaultRedirectStrategy implements RedirectStrategyInterface
{
    public function getRedirectUrl(): string
    {
        return '/';
    }

    public function getSuccessMessage(): string
    {
        return 'Login berhasil!';
    }
}
