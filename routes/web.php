<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;

// Form page 
Route::get('/', [LoanController::class, 'index'])
    ->name('loans.index');

// Calculate and save
Route::post('/calculate', [LoanController::class, 'calculate'])
    ->name('loans.calculate');

// List of saved loans
Route::get('/history', [LoanController::class, 'history'])
    ->name('loans.history');

// Show one saved loan again
Route::get('/loans/{loan}', [LoanController::class, 'Show'])
    ->name('loans.show');

// Dashboard analytics
Route::get('/dashboard', DashboardController::class)->name('dashboard');