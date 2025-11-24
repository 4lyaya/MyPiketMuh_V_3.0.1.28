<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\ClassroomController;
use App\Http\Controllers\Api\AbsenceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Admin only routes
    Route::middleware('admin.api')->group(function () {
        Route::apiResource('users', UserController::class);
    });

    // Other resource routes (adjust middleware as needed)
    Route::apiResource('teachers', TeacherController::class);
    Route::apiResource('classrooms', ClassroomController::class);
    Route::apiResource('absences', AbsenceController::class);

    // Additional custom routes for absences
    Route::get('/absences/teacher/{teacherId}', [AbsenceController::class, 'getByTeacher']);
    Route::get('/absences/classroom/{classroomId}', [AbsenceController::class, 'getByClassroom']);
});
