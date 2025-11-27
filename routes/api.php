<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\FlowController;
use App\Http\Controllers\API\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Routes (No Authentication Required)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login');
    
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:register');
});

// Protected Routes (Require Authentication)
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    
    // Authentication
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
    });
    
    // Flows Management
    Route::apiResource('flows', FlowController::class);
    Route::get('flows/statistics/summary', [FlowController::class, 'stats']);
    
    // Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/stats', [DashboardController::class, 'stats']);
        Route::get('/recent-activity', [DashboardController::class, 'recentActivity']);
        Route::get('/charts', [DashboardController::class, 'charts']);
    });
});

// AI Integration Endpoint (with special rate limit)
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('ai/flows', [FlowController::class, 'store']);
});