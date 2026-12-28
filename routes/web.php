<?php

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\MasterDataController;
use App\Http\Controllers\Api\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Api\Admin\ReportController;
use App\Http\Controllers\Api\Admin\VaccineController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PublicController;
use App\Http\Controllers\SocialiteController;
use Illuminate\Support\Facades\Route;

// Google OAuth
Route::get('/auth/google/redirect', [SocialiteController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [SocialiteController::class, 'callback'])->name('google.callback');

// JSON API Endpoints (session + CSRF protected via web middleware)
Route::prefix('api')->group(function () {
    // Auth
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth');

    // Public Portal
    Route::get('/public/site-info', [PublicController::class, 'siteInfo']);
    Route::get('/public/vaccines', [PublicController::class, 'vaccines']);
    Route::post('/public/contact', [PublicController::class, 'sendContact']);
    Route::get('/public/slot-preview', [PatientController::class, 'slotPreview']);

    // Authenticated Patient
    Route::middleware('auth')->prefix('patient')->group(function () {
        Route::post('/registrations', [PatientController::class, 'storeRegistration']);
        Route::patch('/registrations/{registration}/cancel', [PatientController::class, 'cancelRegistration']);
        Route::get('/history', [PatientController::class, 'history']);
        Route::put('/biodata', [PatientController::class, 'updateBiodata']);
    });

    // Admin Panel (Protected by auth + role:admin)
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Queue & Attendance
        Route::get('/registrations', [AdminRegistrationController::class, 'index']);
        Route::patch('/registrations/{registration}/status', [AdminRegistrationController::class, 'updateStatus']);
        Route::post('/registrations/{registration}/reminder', [AdminRegistrationController::class, 'sendReminder']);
        Route::get('/registrations/{registration}/print', [AdminRegistrationController::class, 'printConsent']);

        // Vaccines CRUD
        Route::get('/vaccines', [VaccineController::class, 'index']);
        Route::post('/vaccines', [VaccineController::class, 'store']);
        Route::put('/vaccines/{vaccine}', [VaccineController::class, 'update']);
        Route::delete('/vaccines/{vaccine}', [VaccineController::class, 'destroy']);

        // Working Times & Service Duration
        Route::get('/working-times', [MasterDataController::class, 'workingTimes']);
        Route::put('/working-times/{workingTime}', [MasterDataController::class, 'updateWorkingTime']);
        Route::get('/service-duration', [MasterDataController::class, 'serviceDuration']);
        Route::put('/service-duration', [MasterDataController::class, 'updateServiceDuration']);

        // Blacklist Patients
        Route::get('/blacklist', [MasterDataController::class, 'blacklistIndex']);
        Route::post('/blacklist', [MasterDataController::class, 'blacklistStore']);
        Route::delete('/blacklist/{blacklistPatient}', [MasterDataController::class, 'blacklistDestroy']);

        // Clinic Holidays
        Route::get('/holidays', [MasterDataController::class, 'holidaysIndex']);
        Route::post('/holidays', [MasterDataController::class, 'holidaysStore']);
        Route::delete('/holidays/{holiday}', [MasterDataController::class, 'holidaysDestroy']);

        // Site Profile & WhatsApp Token
        Route::get('/site-profile', [MasterDataController::class, 'siteProfile']);
        Route::post('/site-profile', [MasterDataController::class, 'updateSiteProfile']);
        Route::put('/whatsapp-token', [MasterDataController::class, 'updateWhatsappToken']);

        // Contact Messages
        Route::get('/contact-messages', [MasterDataController::class, 'contactMessages']);
        Route::patch('/contact-messages/{contactMessage}/read', [MasterDataController::class, 'markContactRead']);
        Route::delete('/contact-messages/{contactMessage}', [MasterDataController::class, 'destroyContactMessage']);

        // Reports & PDF Export
        Route::get('/reports/daily', [ReportController::class, 'daily']);
        Route::get('/reports/daily/pdf', [ReportController::class, 'dailyPdf']);
        Route::get('/reports/range', [ReportController::class, 'range']);
        Route::get('/reports/range/pdf', [ReportController::class, 'rangePdf']);
    });
});

// SPA Catch-all
Route::view('/{any?}', 'app')->where('any', '.*');
