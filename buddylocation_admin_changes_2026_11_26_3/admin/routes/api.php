<?php

use App\Http\Controllers\Api\V1\AgreementController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\ClientBookingController;
use App\Http\Controllers\Api\V1\ClientEnquiryController;
use App\Http\Controllers\Api\V1\ClientProfileController;
use App\Http\Controllers\Api\V1\ClientTransactionController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\PublicConfigController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\EnquiryController;
use App\Http\Controllers\Api\V1\GstSettingsController;
use App\Http\Controllers\Api\V1\RecaptchaSettingsController;
use App\Http\Controllers\Api\V1\RoomController;
use App\Http\Controllers\Api\V1\TestimonialController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AdminSidebarCountsController;


Route::prefix('v1')->group(function () {

    // Public endpoints (rate limited)
    Route::get('/public-config', [PublicConfigController::class, 'show']);
    Route::middleware('throttle:contact')->post('/contact', [ContactController::class, 'store']);
    Route::middleware('throttle:contact')->post('/contact/website', [ContactController::class, 'storeFromWebsite']);
    Route::get('/testimonials', [TestimonialController::class, 'index']);

    // Authentication (public)
    Route::middleware('throttle:login')->post('/auth/login', [AuthController::class, 'login']);
    Route::middleware('throttle:6,1')->post('/auth/register', [AuthController::class, 'register']);

    // Password setup & reset (public — no auth required)
    Route::middleware('throttle:6,1')->get('/auth/validate-set-password', [UserController::class, 'validateSetPassword']);
    Route::middleware('throttle:6,1')->post('/auth/set-password', [UserController::class, 'setPassword']);
    Route::middleware('throttle:6,1')->post('/auth/request-password-reset', [UserController::class, 'requestPasswordReset']);

    // Authenticated user endpoints (any role)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
    });

    // Member endpoints (role: member)
    Route::middleware(['auth:sanctum', 'role:member'])->prefix('user')->group(function () {
        Route::put('/profile', [ClientProfileController::class, 'update']);
        Route::put('/password', [ClientProfileController::class, 'updatePassword']);
        Route::get('/enquiries', [ClientEnquiryController::class, 'index']);
        Route::post('/enquiries', [ClientEnquiryController::class, 'store']);
        Route::get('/rooms', [RoomController::class, 'index']);
        Route::get('/bookings/availability', [ClientBookingController::class, 'availability']);
        Route::get('/bookings/month-availability', [ClientBookingController::class, 'monthAvailability']);
        Route::get('/bookings/complimentary', [ClientBookingController::class, 'complimentary']);
        Route::get('/bookings/printing-complimentary', [ClientBookingController::class, 'printingComplimentary']);
        Route::get('/bookings', [ClientBookingController::class, 'index']);
        Route::post('/bookings', [ClientBookingController::class, 'store']);
        Route::get('/transactions', [ClientTransactionController::class, 'index']);
        Route::get('/transactions/{transaction}/invoice/download', [ClientTransactionController::class, 'downloadInvoice']);
    });

    // Admin endpoints (admin & superadmin)
    Route::middleware(['auth:sanctum', 'role:admin,superadmin'])->prefix('admin')->group(function () {
        Route::get('/sidebar-counts', AdminSidebarCountsController::class);
        // Enquiries management
        Route::put('/password', [AuthController::class, 'changePassword']);
        Route::get('/enquiries', [EnquiryController::class, 'index']);
        Route::post('/enquiries', [EnquiryController::class, 'store']);
        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show']);
        Route::get('/enquiries/{enquiry}/related', [EnquiryController::class, 'related']);
        Route::put('/enquiries/{enquiry}', [EnquiryController::class, 'update']);
        Route::patch('/enquiries/{enquiry}', [EnquiryController::class, 'update']);
        Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy']);
        Route::post('/enquiries/bulk-delete', [EnquiryController::class, 'bulkDelete']);
        Route::post('/enquiries/{id}/restore', [EnquiryController::class, 'restore']);
        Route::post('/enquiries/{enquiry}/convert-to-user', [EnquiryController::class, 'convertToUser']);
        // Users / Members management
        Route::apiResource('users', UserController::class);
        Route::post('/users/{user}/login-as', [UserController::class, 'loginAsUser']);
        Route::post('/users/{id}/restore', [UserController::class, 'restore']);
        Route::get('/users/{user}/team-members', [UserController::class, 'indexTeamMembers']);
        Route::post('/users/{user}/team-members', [UserController::class, 'storeTeamMember']);
        Route::put('/users/{user}/team-members/{teamMember}', [UserController::class, 'updateTeamMember']);
        Route::patch('/users/{user}/team-members/{teamMember}', [UserController::class, 'updateTeamMember']);
        Route::delete('/users/{user}/team-members/{teamMember}', [UserController::class, 'destroyTeamMember']);
        Route::post('/users/{user}/team-members/{teamMember}/login-as', [UserController::class, 'loginAsTeamMember']);

        // Testimonials management
        Route::get('/testimonials', [TestimonialController::class, 'adminIndex']);
        Route::post('/testimonials', [TestimonialController::class, 'store']);
        Route::get('/testimonials/{testimonial}', [TestimonialController::class, 'show']);
        Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update']);
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy']);
        Route::post('/testimonials/bulk-delete', [TestimonialController::class, 'bulkDelete']);

        // Rooms / Bookings / Transactions
        Route::get('/rooms', [RoomController::class, 'index']);
        Route::put('/rooms/{room}', [RoomController::class, 'update']);
        Route::patch('/rooms/{room}', [RoomController::class, 'update']);

        Route::get('/bookings/availability', [BookingController::class, 'availability']);
        Route::get('/bookings/month-availability', [BookingController::class, 'monthAvailability']);
        Route::get('/bookings/complimentary', [BookingController::class, 'complimentary']);
        Route::get('/bookings/complimentary-settings', [BookingController::class, 'complimentarySettings']);
        Route::put('/bookings/complimentary-settings', [BookingController::class, 'updateComplimentarySettings']);
        Route::get('/bookings/printing-complimentary', [BookingController::class, 'printingComplimentary']);
        Route::get('/bookings/printing-complimentary-settings', [BookingController::class, 'printingComplimentarySettings']);
        Route::put('/bookings/printing-complimentary-settings', [BookingController::class, 'updatePrintingComplimentarySettings']);
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::post('/bookings/bulk', [BookingController::class, 'storeBulk']);
        Route::get('/bookings/{booking}', [BookingController::class, 'show']);
        Route::put('/bookings/{booking}', [BookingController::class, 'update']);
        Route::patch('/bookings/{booking}', [BookingController::class, 'update']);
        Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);

        Route::get('/transactions', [TransactionController::class, 'index']);
        Route::post('/transactions', [TransactionController::class, 'store']);
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);
        Route::put('/transactions/{transaction}', [TransactionController::class, 'update']);
        Route::patch('/transactions/{transaction}', [TransactionController::class, 'update']);
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy']);
        Route::post('/transactions/{transaction}/invoice', [TransactionController::class, 'generateInvoice']);
        Route::get('/transactions/{transaction}/invoice/download', [TransactionController::class, 'downloadInvoice']);

        Route::get('/gst-settings', [GstSettingsController::class, 'show']);
        Route::put('/gst-settings', [GstSettingsController::class, 'update']);

        Route::get('/recaptcha-settings', [RecaptchaSettingsController::class, 'show']);
        Route::put('/recaptcha-settings', [RecaptchaSettingsController::class, 'update']);

        Route::get('/agreements/template',        [AgreementController::class, 'getTemplate']);
        Route::put('/agreements/template',        [AgreementController::class, 'saveTemplate']);
        Route::post('/agreements/template/reset', [AgreementController::class, 'resetTemplate']);
        Route::get('/agreements/last-saved', [AgreementController::class, 'getLastSaved']);
        Route::put('/agreements/last-saved', [AgreementController::class, 'saveLastSaved']);
        Route::get('/agreements/signature',    [AgreementController::class, 'getSignature']);
        Route::post('/agreements/signature',   [AgreementController::class, 'uploadSignature']);
        Route::delete('/agreements/signature', [AgreementController::class, 'deleteSignature']);
        Route::post('/agreements/generate',  [AgreementController::class, 'generate']);
    });

    // Superadmin endpoints (superadmin only)
    Route::middleware(['auth:sanctum', 'role:superadmin'])->prefix('superadmin')->group(function () {
        Route::apiResource('users', UserController::class);
    });

});
