<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AbsenceController as AdminAbsenceController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\ClassroomController as AdminClassroomController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExportAbsenceController as AdminExportAbsenceController;

// Rute untuk admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Settings
    Route::get('/', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::post('/theme', [AdminSettingsController::class, 'updateTheme'])->name('settings.theme');
    Route::post('/date', [AdminSettingsController::class, 'updateDateFormat'])->name('settings.date');
    Route::get('/about', [AdminSettingsController::class, 'about'])->name('settings.about');
    Route::post('/admin/settings', [AdminSettingsController::class, 'styleUpdate'])->name('settings.style.update');
    Route::get('/backup', function () {
        return view('admin.settings.backup');
    })->name('settings.backup');

    // Backup Full Data Excel dan Pdf
    Route::post('/backup/full/{type}', [BackupController::class, 'full'])->name('backup.full');
    Route::post('/backup/partial/{table}/{type}', [BackupController::class, 'partial'])->name('backup.partial');

    // Export Mpdf
    Route::get('/exports/form', [AdminExportAbsenceController::class, 'form'])->name('exports.form');
    Route::post('/exports/export', [AdminExportAbsenceController::class, 'export'])->name('exports.export');

    // Import Excel
    Route::get('import', [ImportController::class, 'index'])->name('import');
    Route::post('import/teachers', [ImportController::class, 'importTeachers'])->name('import.teachers');
    Route::post('import/classrooms', [ImportController::class, 'importClassrooms'])->name('import.classrooms');

    // Template Excel
    Route::get('/template/teachers', [ImportController::class, 'downloadTeachersTemplate'])->name('import.template.teachers');
    Route::get('/template/classrooms', [ImportController::class, 'downloadClassroomsTemplate'])->name('import.template.classrooms');

    // Kelola Absensi
    Route::get('/absences', [AdminAbsenceController::class, 'index'])->name('absences.index');
    Route::get('/absences/create', [AdminAbsenceController::class, 'create'])->name('absences.create');
    Route::post('/absences', [AdminAbsenceController::class, 'store'])->name('absences.store');
    Route::get('/absences/{absence}', [AdminAbsenceController::class, 'show'])->name('absences.show');
    Route::get('/absences/{absence}/edit', [AdminAbsenceController::class, 'edit'])->name('absences.edit');
    Route::put('/absences/{absence}', [AdminAbsenceController::class, 'update'])->name('absences.update');
    Route::delete('/absences/{absence}', [AdminAbsenceController::class, 'destroy'])->name('absences.destroy');

    // Kelola Kelas
    Route::get('/classrooms', [AdminClassroomController::class, 'index'])->name('classrooms.index');
    Route::get('/classrooms/create', [AdminClassroomController::class, 'create'])->name('classrooms.create');
    Route::post('/classrooms', [AdminClassroomController::class, 'store'])->name('classrooms.store');
    Route::get('/classrooms/{classroom}', [AdminClassroomController::class, 'show'])->name('classrooms.show');
    Route::get('/classrooms/{classroom}/edit', [AdminClassroomController::class, 'edit'])->name('classrooms.edit');
    Route::put('/classrooms/{classroom}', [AdminClassroomController::class, 'update'])->name('classrooms.update');
    Route::delete('/classrooms/{classroom}', [AdminClassroomController::class, 'destroy'])->name('classrooms.destroy');

    // Kelola Guru
    Route::get('/teachers', [AdminTeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create', [AdminTeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers', [AdminTeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/{teacher}', [AdminTeacherController::class, 'show'])->name('teachers.show');
    Route::get('/teachers/{teacher}/edit', [AdminTeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/teachers/{teacher}', [AdminTeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [AdminTeacherController::class, 'destroy'])->name('teachers.destroy');
    Route::post('/teachers/{id}/restore', [AdminTeacherController::class, 'restore'])->name('teachers.restore');
    Route::delete('/teachers/{id}/force-delete', [AdminTeacherController::class, 'deletePermanent'])->name('teachers.force-delete');

    // Kelola User
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
