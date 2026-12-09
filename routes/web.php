<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

Route::get('/', [LoanController::class, 'index'])
    ->name('loans.index');

Route::post('/calculate', [LoanController::class, 'calculate'])
    ->name('loans.calculate');

// Loan History
Route::get('/loans/history', [LoanController::class, 'history'])
    ->name('loans.history');

// View Loan Details
Route::get('/loans/{loan}', [LoanController::class, 'show'])
    ->name('loans.show');

// Delete Loan
Route::delete('/loans/{loan}', [LoanController::class, 'destroy'])
    ->name('loans.destroy');

Route::get('/dashboard', [LoanController::class, 'dashboard'])
    ->name('loans.dashboard');