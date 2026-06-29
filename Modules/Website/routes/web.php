<?php

use Illuminate\Support\Facades\Route;
use Modules\Website\Http\Controllers\WebsiteController;

Route::group(['middleware' => 'web'], function () {
    Route::get('/', [WebsiteController::class, 'index'])->name('website.home');
    Route::get('/about', [WebsiteController::class, 'about'])->name('website.about');
    Route::get('/services', [WebsiteController::class, 'services'])->name('website.services');
    Route::get('/doctors', [WebsiteController::class, 'doctors'])->name('website.doctors');
    Route::get('/doctor-profile/{doctor}', [WebsiteController::class, 'doctorProfile'])->name('website.doctor-profile');
    Route::get('/schedule', [WebsiteController::class, 'schedule'])->name('website.schedule');
    Route::get('/appointment', [WebsiteController::class, 'appointment'])->name('website.appointment');
    Route::post('/appointment', [WebsiteController::class, 'storeAppointment'])->name('website.appointment.store');
    Route::get('/faq', [WebsiteController::class, 'faq'])->name('website.faq');
    Route::get('/privacy-policy', [WebsiteController::class, 'privacyPolicy'])->name('website.privacy');
    Route::get('/delete-account', [WebsiteController::class, 'deleteAccount'])->name('website.delete-account');
    Route::get('/gallery', [WebsiteController::class, 'gallery'])->name('website.gallery');
    Route::get('/contact', [WebsiteController::class, 'contact'])->name('website.contact');
    Route::post('/contact', [WebsiteController::class, 'storeContact'])->name('website.contact.submit');
    Route::get('/lab', [WebsiteController::class, 'lab'])->name('website.lab');
    Route::post('/lab', [WebsiteController::class, 'storeLab'])->name('website.lab.store');
    Route::get('/pharmacy', [WebsiteController::class, 'pharmacy'])->name('website.pharmacy');
    Route::post('/pharmacy', [WebsiteController::class, 'storePharmacy'])->name('website.pharmacy.store');
    Route::get('/doctors/{doctor}/availability', [WebsiteController::class, 'getAvailability'])->name('website.doctor.availability');
    Route::get('/doctors/{doctor}/slots', [WebsiteController::class, 'getSlots'])->name('website.doctor.slots');
});
