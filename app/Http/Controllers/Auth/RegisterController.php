<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\AuthenticationService;
use App\Services\SessionService;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function __construct(
        private AuthenticationService $authService,
        private SessionService $sessionService
    ) {}

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $this->authService->createUser($request->validated());

        $this->sessionService->flashSuccess('User berhasil dibuat');

        return redirect()->route('admin.users.index');
    }
}
