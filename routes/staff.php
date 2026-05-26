<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;

Route::prefix('staff')->group(function () {




    // Login Page
    Route::get('/login', function () {
        return view('staff.login');
    })->name('staff.login');






    // Staff Dashboard
    Route::view('/dashboard', 'staff.staffmaster')
        ->middleware('auth')
        ->name('staff.dashboard');

});