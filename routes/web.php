<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PublicAbsenceController;

// Public Routes (bisa diakses tanpa login)
Route::get('/', [PublicAbsenceController::class, 'index'])->name('home');
Route::get('/absences', [PublicAbsenceController::class, 'index'])->name('public.absences.index');
Route::get('/absences/{absence}', [PublicAbsenceController::class, 'show'])->name('public.absences.show');

// Rute untuk autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Logout (bisa diakses oleh semua user yang terautentikasi)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Include rute admin dan guru dari file terpisah
require __DIR__ . '/admin.php';
require __DIR__ . '/guru.php';

// Redirect untuk user yang sudah login mengakses root
Route::get('/redirect', function () {
    if (auth()->check()) {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        }
    }

    return redirect()->route('login');
})->name('redirect');
