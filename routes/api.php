<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodScanController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\WeightController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/auth/register', RegisterController::class);
Route::post('/auth/login', LoginController::class);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Profile
    Route::get('/user/profile', [ProfileController::class, 'show']);
    Route::put('/user/profile', [ProfileController::class, 'update']);

    // Dashboard
    Route::get('/dashboard', DashboardController::class);

    // Food entries
    Route::post('/food/scan', [FoodScanController::class, 'store']);
    Route::post('/food/manual', [FoodScanController::class, 'storeManual']);
    Route::delete('/food/{foodEntry}', [FoodScanController::class, 'destroy']);

    // History
    Route::get('/food/history', [HistoryController::class, 'index']);

    // Stats
    Route::get('/stats/weekly', [StatsController::class, 'weekly']);

    // Weight
    Route::get('/weight', [WeightController::class, 'index']);
    Route::post('/weight', [WeightController::class, 'store']);

    // Achievements
    Route::get('/achievements', [AchievementController::class, 'index']);
});
