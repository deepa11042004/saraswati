<?php

use Illuminate\Support\Facades\Route;
use Modules\Api\Http\Controllers\ApiBaseController;
use Modules\Api\Http\Controllers\DepartmentController;
use Modules\Api\Http\Controllers\DoctorController;
use Modules\Api\Http\Controllers\AppointmentController;
use Modules\Api\Http\Controllers\ScheduleController;
use Modules\Api\Http\Controllers\ContactController;
use Modules\Api\Http\Controllers\LabRequestController;
use Modules\Api\Http\Controllers\PharmacyRequestController;
use Modules\Api\Http\Controllers\DoctorSlotController;
use Modules\Api\Http\Controllers\GalleryController;
use Modules\Api\Http\Controllers\AuthController;

// Health check
Route::get('/health', [ApiBaseController::class, 'health']);

// Auth (public) — rate limited per IP to deter brute force / spam
Route::post('auth/register',        [AuthController::class, 'register'])->middleware('throttle:10,60');        // 10 / hour
Route::post('auth/login',           [AuthController::class, 'login'])->middleware('throttle:5,1');             // 5 / minute
Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,60');   // 3 / hour
Route::post('auth/reset-password',  [AuthController::class, 'resetPassword'])->middleware('throttle:5,60');    // 5 / hour

// Auth (requires token)
Route::middleware('auth.api')->group(function () {
    Route::get('auth/me',     [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // Appointment management for the logged-in user (ownership-checked in controller)
    Route::patch('appointments/{id}/cancel',     [AppointmentController::class, 'cancel']);
    Route::patch('appointments/{id}/reschedule', [AppointmentController::class, 'reschedule']);
});

// Public endpoints (no auth needed)
Route::apiResource('departments', DepartmentController::class)->only(['index', 'show']);
Route::apiResource('doctors', DoctorController::class)->only(['index', 'show']);
Route::apiResource('galleries', GalleryController::class)->only(['index', 'show']);
Route::get('doctors/{id}/availability', [DoctorController::class, 'getAvailability']);
Route::get('doctors/{id}/slots', [DoctorController::class, 'getSlots']);
Route::get('doctors/{id}/dates', [DoctorController::class, 'getDates']);

Route::apiResource('schedules', ScheduleController::class)->only(['index']);
Route::post('appointments', [AppointmentController::class, 'store']);
Route::get('appointments/{id}', [AppointmentController::class, 'show']);
Route::post('contact', [ContactController::class, 'store']);

Route::get('lab-options', [LabRequestController::class, 'options']);
Route::get('lab-tests', [LabRequestController::class, 'tests']);
Route::get('lab-test', [LabRequestController::class, 'tests']);
Route::get('lab-requests', [LabRequestController::class, 'index']);
Route::post('lab-requests', [LabRequestController::class, 'store']);
Route::get('lab-requests/{id}', [LabRequestController::class, 'show']);

Route::get('pharmacy-requests', [PharmacyRequestController::class, 'index']);
Route::post('pharmacy-requests', [PharmacyRequestController::class, 'store']);
Route::get('pharmacy-requests/{id}', [PharmacyRequestController::class, 'show']);

Route::get('slots', [DoctorSlotController::class, 'index']);
Route::post('slots/refresh', [DoctorSlotController::class, 'refresh']);
