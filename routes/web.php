<?php

use App\Http\Controllers\AdminEventRegistrationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentEventRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'create'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:signup')
        ->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/student/home', [DashboardController::class, 'student'])
        ->middleware('role:student')
        ->name('student.home');

    Route::resource('student/registrations', StudentEventRegistrationController::class)
        ->only(['index', 'show', 'create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('role:student')
        ->names('student.registrations');

    Route::get('/admin/home', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.home');

    Route::resource('admin/registrations', AdminEventRegistrationController::class)
        ->only(['index', 'show', 'update'])
        ->middleware('role:admin')
        ->names('admin.registrations');
});
