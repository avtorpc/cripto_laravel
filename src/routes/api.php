<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\DepositController;

Route::post('/withdraw', [WithdrawController::class, 'withdraw']);

Route::post('/deposit', [DepositController::class, 'deposit']);
