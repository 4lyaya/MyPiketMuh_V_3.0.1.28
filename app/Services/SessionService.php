<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SessionService
{
    public function regenerateSession(Request $request): void
    {
        $request->session()->regenerate();
    }

    public function invalidateSession(Request $request): void
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function flashSuccess(string $message): void
    {
        Session::flash('success', $message);
    }

    public function flashError(string $message): void
    {
        Session::flash('error', $message);
    }
}
