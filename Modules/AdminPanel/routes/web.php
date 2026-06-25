<?php

use Illuminate\Support\Facades\Route;
use Modules\AdminPanel\Http\Controllers\AuthController;
use Modules\AdminPanel\Http\Controllers\DashboardController;
use Modules\AdminPanel\Http\Controllers\UserController;
use Modules\AdminPanel\Http\Controllers\DepartmentController;
use Modules\AdminPanel\Http\Controllers\DoctorController;
use Modules\AdminPanel\Http\Controllers\PatientController;
use Modules\AdminPanel\Http\Controllers\AppointmentController;
use Modules\AdminPanel\Http\Controllers\StaffController;
use Modules\AdminPanel\Http\Controllers\BillingController;
use Modules\AdminPanel\Http\Controllers\ContactMessageController;
use Modules\AdminPanel\Http\Controllers\LabRequestController;
use Modules\AdminPanel\Http\Controllers\LabPackageController;
use Modules\AdminPanel\Http\Controllers\PharmacyRequestController;
use Modules\AdminPanel\Http\Controllers\ScheduleController;
use Modules\AdminPanel\Http\Controllers\ReportController;
use Modules\AdminPanel\Http\Controllers\GalleryController;

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Panel Routes (protected)
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('doctors', DoctorController::class);
    Route::get('doctors/{doctor}/slots', [DoctorController::class, 'slots'])->name('doctors.slots');
    Route::resource('patients', PatientController::class);
    Route::resource('appointments', AppointmentController::class);
    Route::resource('staff', StaffController::class);
    Route::resource('billings', BillingController::class);
    Route::resource('schedules', ScheduleController::class);

    // Contact Messages (no create/edit)
    Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('lab-requests', LabRequestController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('pharmacy-requests', PharmacyRequestController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('lab-packages', LabPackageController::class)->except(['show']);
    Route::resource('gallery', GalleryController::class)->except(['show', 'edit', 'update']);

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/appointments', [ReportController::class, 'appointments'])->name('reports.appointments');
    Route::get('reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('reports/doctors', [ReportController::class, 'doctors'])->name('reports.doctors');
    Route::get('reports/departments', [ReportController::class, 'departments'])->name('reports.departments');
});
