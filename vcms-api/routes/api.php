<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClampingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\GpsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Public Routes - Authentication (Public, no auth required)
Route::post('/auth/register', [AuthController::class, 'register'])->withoutMiddleware('throttle:api');
Route::post('/auth/login', [AuthController::class, 'login'])->withoutMiddleware('throttle:api');

// Health check (public)
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
})->withoutMiddleware('throttle:api');

// Protected Routes - Requires Authentication
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth Routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

    // Clamping Records
    Route::prefix('clampings')->group(function () {
        Route::get('/', [ClampingController::class, 'index']);
        Route::post('/', [ClampingController::class, 'store']);
        Route::get('/{id}', [ClampingController::class, 'show']);
        Route::put('/{id}', [ClampingController::class, 'update']);
        Route::post('/{id}/release', [ClampingController::class, 'release']);
    });

    // Payments
    Route::prefix('payments')->group(function () {
        Route::get('/', [PaymentController::class, 'index']);
        Route::post('/', [PaymentController::class, 'store']);
        Route::get('/{id}', [PaymentController::class, 'show']);
        Route::post('/{id}/confirm', [PaymentController::class, 'confirm']);
    });

    // GPS Tracking
    Route::prefix('gps')->group(function () {
        Route::post('/track', [GpsController::class, 'track']);
        Route::get('/history', [GpsController::class, 'history']);
        Route::get('/latest', [GpsController::class, 'latest']);
        Route::get('/team-locations', [GpsController::class, 'teamLocations']);
    });
});
