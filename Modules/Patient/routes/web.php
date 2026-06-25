<?php

use Illuminate\Support\Facades\Route;
use Modules\Patient\Http\Controllers\Web\AuthController;
use Modules\Patient\Http\Controllers\Web\DashboardController;
use Modules\Patient\Http\Controllers\Web\AppointmentController;
use Modules\Patient\Http\Controllers\Web\BillingController;

// Patient Authentication
Route::get('/patient/login', [AuthController::class, 'showLogin'])->name('patient.login');
Route::post('/patient/login', [AuthController::class, 'login'])->name('patient.login.submit');
Route::get('/patient/register', [AuthController::class, 'showRegister'])->name('patient.register');
Route::post('/patient/register', [AuthController::class, 'register'])->name('patient.register.submit');
Route::post('/patient/logout', [AuthController::class, 'logout'])->name('patient.logout');

// Patient Protected Routes
Route::prefix('patient')->name('patient.')->middleware(['patient.auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/book', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments/book', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    // Billing
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::get('/billing/{id}', [BillingController::class, 'show'])->name('billing.show');
});
