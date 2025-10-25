<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\RideController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Routes with authentication
Route::middleware('auth:sanctum')->group(function () {
    // Products API
    Route::apiResource('products', ProductController::class);
    
    // Services API
    Route::apiResource('services', ServiceController::class);
    
    // Rides API
    Route::apiResource('rides', RideController::class);
    Route::post('rides/{ride}/join', [RideController::class, 'join'])->name('rides.join');
    Route::delete('rides/{ride}/leave', [RideController::class, 'leave'])->name('rides.leave');
});

// Public API routes (read-only)
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);

Route::get('services', [ServiceController::class, 'index']);
Route::get('services/{service}', [ServiceController::class, 'show']);

Route::get('rides', [RideController::class, 'index']);
Route::get('rides/{ride}', [RideController::class, 'show']);
