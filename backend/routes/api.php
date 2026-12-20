<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\GuestController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PublicInvitationController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\TemplateController;
use App\Http\Controllers\Api\UploadController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Public Health Check
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $dbConnected = true;
    } catch (Throwable) {
        $dbConnected = false;
    }

    return response()->json([
        'status' => 'ok',
        'service' => 'dg-invitation-laravel-api',
        'database' => [
            'engine' => config('database.default'),
            'connected' => $dbConnected,
            'name' => config('database.connections.mysql.database'),
        ],
    ]);
});

// Auth (Rate Limited)
Route::get('/auth/providers', [SocialAuthController::class, 'providers']);
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/google', [SocialAuthController::class, 'google']);
    Route::post('/auth/telegram', [SocialAuthController::class, 'telegram']);
});
Route::get('/auth/me', [AuthController::class, 'me']);
Route::post('/auth/logout', [AuthController::class, 'logout']);

// Public Templates, Pricing Plans & Personalized Invitations
Route::get('/templates', [TemplateController::class, 'index']);
Route::get('/plans', [OrderController::class, 'plans']);
Route::get('/invite/{slug}', [PublicInvitationController::class, 'show']);
Route::post('/invite/{slug}/rsvp', [PublicInvitationController::class, 'submitRsvp'])
    ->middleware('throttle:20,1');

// Authenticated User / Host Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/auth/me', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'updatePassword']);
    Route::post('/upload', [UploadController::class, 'store'])->middleware('throttle:60,1');

    // Host Events CRUD
    Route::get('/events', [EventController::class, 'index']);
    Route::post('/events', [EventController::class, 'store']);
    Route::get('/events/{event}', [EventController::class, 'show']);
    Route::put('/events/{event}', [EventController::class, 'update']);
    Route::post('/events/{event}/telegram-test', [EventController::class, 'testTelegram'])->middleware('throttle:10,1');
    Route::delete('/events/{event}', [EventController::class, 'destroy']);

    // Host Guest (Invitationer) CRUD + Bulk CSV + Event-Day Check-In
    Route::post('/events/{event}/guests', [GuestController::class, 'store']);
    Route::post('/events/{event}/guests/bulk', [GuestController::class, 'bulkImport']);
    Route::post('/events/{event}/guests/checkin', [GuestController::class, 'checkIn']);
    Route::put('/events/{event}/guests/{guest}', [GuestController::class, 'update']);
    Route::delete('/events/{event}/guests/{guest}', [GuestController::class, 'destroy']);

    // Host KHQR Payment Orders
    Route::get('/orders', [OrderController::class, 'myOrders']);
    Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:15,1');

    // Admin-Only Routes (RBAC Protected)
    Route::middleware('admin')->group(function () {
        Route::get('/admin/orders', [OrderController::class, 'adminIndex']);
        Route::post('/admin/orders/{order}/approve', [OrderController::class, 'approve'])->middleware('throttle:30,1');
        Route::post('/admin/orders/{order}/reject', [OrderController::class, 'reject'])->middleware('throttle:30,1');

        Route::get('/admin/plans', [OrderController::class, 'adminPlans']);
        Route::post('/admin/plans', [OrderController::class, 'storePlan'])->middleware('throttle:30,1');
        Route::put('/admin/plans/{plan}', [OrderController::class, 'updatePlan'])->middleware('throttle:30,1');
        Route::delete('/admin/plans/{plan}', [OrderController::class, 'destroyPlan'])->middleware('throttle:30,1');
        Route::put('/admin/merchant-settings', [OrderController::class, 'updateMerchantSettings'])->middleware('throttle:30,1');
        Route::get('/admin/social-auth', [SocialAuthController::class, 'adminSettings']);
        Route::put('/admin/social-auth', [SocialAuthController::class, 'updateAdminSettings'])->middleware('throttle:30,1');
        Route::get('/admin/settings', [AdminController::class, 'settingsIndex']);
        Route::post('/admin/settings', [AdminController::class, 'settingsStore'])->middleware('throttle:30,1');
        Route::put('/admin/settings/{setting}', [AdminController::class, 'settingsUpdate'])->middleware('throttle:30,1');
        Route::delete('/admin/settings/{setting}', [AdminController::class, 'settingsDestroy'])->middleware('throttle:30,1');
        Route::post('/templates', [TemplateController::class, 'store'])->middleware('throttle:30,1');
        Route::post('/templates/upload-zip', [UploadController::class, 'storeTemplateZip'])->middleware('throttle:15,1');
        Route::put('/templates/{template}', [TemplateController::class, 'update'])->middleware('throttle:30,1');
        Route::delete('/templates/{template}', [TemplateController::class, 'destroy'])->middleware('throttle:30,1');

        Route::get('/admin/stats', [AdminController::class, 'stats']);
        Route::get('/admin/db-status', [AdminController::class, 'dbStatus']);
        Route::get('/admin/events', [AdminController::class, 'events']);
        Route::patch('/admin/events/{event}/billing', [AdminController::class, 'updateEventBilling'])->middleware('throttle:30,1');
        Route::get('/admin/users', [AdminController::class, 'users']);
        Route::put('/admin/users/{user}', [AdminController::class, 'updateUserRole'])->middleware('throttle:30,1');
        Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->middleware('throttle:20,1');
        Route::get('/admin/backup', [AdminController::class, 'backup'])->middleware('throttle:10,1');
    });
});
