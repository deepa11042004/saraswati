<?php

use Illuminate\Support\Facades\Route;
use Modules\Doctor\Http\Controllers\Api\AuthController;
use Modules\Doctor\Http\Controllers\Api\AppointmentController;

Route::prefix('doctor')->name('doctor.api.')->group(function () {
    // Public: Doctor login
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // Protected: Doctor-specific API endpoints (can use sanctum or session guard)
    Route::middleware([])->group(function () {
        // Appointments
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/today', [AppointmentController::class, 'todaysAppointments'])->name('appointments.today');
        Route::get('/appointments/stats', [AppointmentController::class, 'stats'])->name('appointments.stats');
        Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::patch('/appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
    });
});
