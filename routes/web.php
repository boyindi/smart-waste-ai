<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Smart Waste AI
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
