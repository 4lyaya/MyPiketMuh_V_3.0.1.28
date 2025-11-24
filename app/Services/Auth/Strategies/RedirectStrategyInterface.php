<?php

namespace App\Services\Auth\Strategies;

interface RedirectStrategyInterface
{
    public function getRedirectUrl(): string;
    public function getSuccessMessage(): string;
}
