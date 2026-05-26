<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;

Route::prefix('admin')->group(function () {

    // Login Page (GET)
    Route::get('/login', function () {
        return view('admin.login');
    })->name('admin.login');

    // Login Submit (POST)
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

    // Protected Routes
    Route::middleware('auth:admin')->group(function () {
        
        Route::get('/dashboard', function () {
            return view('admin.admin_master');
        })->name('admin.dashboard');

    });

});