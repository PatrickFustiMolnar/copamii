<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CovoiturageController;
use App\Http\Controllers\AuthController;

// Public routes
Route::get('/', function () {
    return view('home');
})->name('home');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/auth/session', [AuthController::class, 'checkSession'])->name('auth.session');
    
    // Messages
    Route::get('/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{userId}', [App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::get('/messages/create/{userId?}', [App\Http\Controllers\MessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{id}/read', [App\Http\Controllers\MessageController::class, 'markAsRead'])->name('messages.read');
    Route::get('/messages/unread/count', [App\Http\Controllers\MessageController::class, 'getUnreadCount'])->name('messages.unread.count');
    
    // Products
    Route::get('/produits', [ProductController::class, 'index'])->name('produits.index');
    Route::post('/produits', [ProductController::class, 'store'])->name('produits.store');
    
    // Services
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    
    // Covoiturage
    Route::get('/covoiturage', [CovoiturageController::class, 'index'])->name('covoiturage.index');
    Route::post('/covoiturage', [CovoiturageController::class, 'store'])->name('covoiturage.store');
    Route::post('/covoiturage/{id}/join', [CovoiturageController::class, 'join'])->name('covoiturage.join');
    Route::post('/covoiturage/nearby', [CovoiturageController::class, 'findNearby'])->name('covoiturage.nearby');
    Route::post('/covoiturage/geocode', [CovoiturageController::class, 'geocode'])->name('covoiturage.geocode');
    Route::post('/covoiturage/reverse-geocode', [CovoiturageController::class, 'reverseGeocode'])->name('covoiturage.reverse-geocode');
    
    // Analytics
    Route::get('/analytics', [App\Http\Controllers\AnalyticsController::class, 'dashboard'])->name('analytics.dashboard');
    Route::get('/analytics/products', [App\Http\Controllers\AnalyticsController::class, 'products'])->name('analytics.products');
    Route::get('/analytics/services', [App\Http\Controllers\AnalyticsController::class, 'services'])->name('analytics.services');
    Route::get('/analytics/rides', [App\Http\Controllers\AnalyticsController::class, 'rides'])->name('analytics.rides');
    Route::get('/analytics/messages', [App\Http\Controllers\AnalyticsController::class, 'messages'])->name('analytics.messages');
    Route::get('/analytics/chart-data', [App\Http\Controllers\AnalyticsController::class, 'chartData'])->name('analytics.chart-data');
});