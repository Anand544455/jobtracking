<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CaseController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home.HomePage');
});

Route::get('/track-job', function () {
    return view('jobs.trackJob');
});

// ==========================================
// PROTECTED ADMIN ROUTES
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/admin/all-cases', [CaseController::class, 'index'])
        ->name('admin.all_cases');

    Route::get('/admin/add-case', [CaseController::class, 'create'])
        ->name('admin.add_case');

});

// ==========================================
// SEPARATE ROUTE FILES
// ==========================================

require __DIR__.'/admin.php';
require __DIR__.'/staff.php';
require __DIR__.'/engineer.php';
require __DIR__.'/customer.php';