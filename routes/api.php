<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'me']);
    Route::post('/logout', [UserController::class, 'logout']);
    Route::get('/dashboard', [UserController::class, 'dashboard']);
    Route::get('/transactions', [UserController::class, 'transactions']);

    Route::post('/transfer', [TransferController::class, 'transfer']);
});