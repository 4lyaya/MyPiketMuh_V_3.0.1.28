<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Teacher\AbsenceController as TeacherAbsenceController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\ExportAbsenceController as TeacherExportAbsenceController;
use App\Http\Controllers\Teacher\SettingsController as TeacherSettingsController;

// Rute untuk guru
Route::middleware(['auth', 'guru'])->prefix('guru')->name('guru.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

    // Settings
    Route::get('/settings/about', [TeacherSettingsController::class, 'about'])->name('settings.about');

    // Export Mpdf
    Route::get('/exports/form', [TeacherExportAbsenceController::class, 'form'])->name('exports.form');
    Route::post('/exports/export', [TeacherExportAbsenceController::class, 'export'])->name('exports.export');

    // Kelola Absensi (tanpa delete)
    Route::get('/absences', [TeacherAbsenceController::class, 'index'])->name('absences.index');
    Route::get('/absences/create', [TeacherAbsenceController::class, 'create'])->name('absences.create');
    Route::post('/absences', [TeacherAbsenceController::class, 'store'])->name('absences.store');
    Route::get('/absences/{absence}', [TeacherAbsenceController::class, 'show'])->name('absences.show');
    Route::get('/absences/{absence}/edit', [TeacherAbsenceController::class, 'edit'])->name('absences.edit');
    Route::put('/absences/{absence}', [TeacherAbsenceController::class, 'update'])->name('absences.update');
});