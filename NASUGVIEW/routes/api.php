<?php
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LoginController;


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::apiResource('businesses', BusinessController::class);
    // Other protected routes
    Route::get('/reviews', function() {
        return response()->json(['reviews' => []]); // Replace with real data/controller
    });
});

Route::post('/register', [RegisteredUserController::class, 'store']);

// 
Route::get('/login', function() {
    return response()->json(['message' => 'Log route is working.']);
});

Route::post('/login', [LoginController::class, 'apiLogin']);

// Mobile Event Calendar API
use App\Http\Controllers\Negosyo\EventController;
Route::get('/events/calendar', [EventController::class, 'apiEvents']);
// Alias for mobile app compatibility
Route::get('/events', [EventController::class, 'apiEvents']);

// Registration API for mobile app
use App\Http\Controllers\RegistrationController;
Route::post('/registration', [RegistrationController::class, 'store']);