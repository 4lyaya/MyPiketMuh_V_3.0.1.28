<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\Auth\Strategies\GuruRedirectStrategy;
use App\Services\Auth\Strategies\AdminRedirectStrategy;
use App\Services\Auth\Strategies\DefaultRedirectStrategy;

class RedirectService
{
    private $strategies;

    public function __construct()
    {
        $this->strategies = [
            'admin' => new AdminRedirectStrategy(),
            'guru' => new GuruRedirectStrategy(),
        ];
    }

    public function getRedirectUrl(User $user): string
    {
        $strategy = $this->strategies[$user->role] ?? new DefaultRedirectStrategy();
        return $strategy->getRedirectUrl();
    }

    public function getSuccessMessage(User $user): string
    {
        $strategy = $this->strategies[$user->role] ?? new DefaultRedirectStrategy();
        return $strategy->getSuccessMessage();
    }
}
