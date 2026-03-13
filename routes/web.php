<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Homepage - redirect to login
Route::get('/', function () {
    return redirect('/login');
});

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

// Logout Route (protected)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Dashboard Route (protected)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');