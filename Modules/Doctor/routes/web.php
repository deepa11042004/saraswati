<?php

use Illuminate\Support\Facades\Route;
use Modules\Doctor\Http\Controllers\Web\AuthController;
use Modules\Doctor\Http\Controllers\Web\DashboardController;
use Modules\Doctor\Http\Controllers\Web\ProfileController;
use Modules\Doctor\Http\Controllers\Web\AppointmentController;

// Doctor Authentication
Route::get('/doctor/login', [AuthController::class, 'showLogin'])->name('doctor.login');
Route::post('/doctor/login', [AuthController::class, 'login'])->name('doctor.login.submit');
Route::post('/doctor/logout', [AuthController::class, 'logout'])->name('doctor.logout');

// Doctor Protected Routes
Route::prefix('doctor')->name('doctor.')->middleware(['doctor.auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
});
