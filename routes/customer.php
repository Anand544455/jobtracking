<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::prefix('customer')->group(function () {
    // Customer Login
    Route::get('/login', function () {
        return view('customer.login');
    })->name('customer.login');

    // Customer Registration
    Route::get('/register', function () {
        return view('customer.register');
    })->name('customer.register');

    // Add Case View
    Route::get('/add-case', function () {
        return view('customer.addCase');
    })->name('customer.addCase');
});


Route::get('/customer/login', [CustomerController::class, 'login'])->name('customer.login');
Route::get('/customer/register', [CustomerController::class, 'register'])->name('customer.register');