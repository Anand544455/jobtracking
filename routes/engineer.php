<?php

use Illuminate\Support\Facades\Route;

Route::get('/engineer/login', function () {
    return view('engineer.login');
})->name('engineer.login');