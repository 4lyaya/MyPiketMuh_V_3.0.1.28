<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthenticationService;
use App\Services\Auth\RedirectService;
use App\Services\SessionService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function __construct(
        private AuthenticationService $authService,
        private RedirectService $redirectService,
        private SessionService $sessionService
    ) {}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (!$this->authService->attemptLogin($request->only('email', 'password'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ]);
        }

        $user = $this->authService->getAuthenticatedUser();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Terjadi kesalahan saat login.',
            ]);
        }

        $this->sessionService->regenerateSession($request);

        return $this->handleSuccessfulLogin($user);
    }

    private function handleSuccessfulLogin($user): RedirectResponse
    {
        $redirectUrl = $this->redirectService->getRedirectUrl($user);
        $successMessage = $this->redirectService->getSuccessMessage($user);

        return redirect($redirectUrl)
            ->with('login_success', true)
            ->with('success', $successMessage);
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();
        $this->sessionService->invalidateSession($request);

        return redirect()
            ->route('public.absences.index')
            ->with('logout_success', true)
            ->with('success', 'Logout berhasil!');
    }
}
