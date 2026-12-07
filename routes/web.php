<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

Route::get('/', [LoanController::class, 'index'])
    ->name('loans.index');

Route::post('/calculate', [LoanController::class, 'calculate'])
    ->name('loans.calculate');