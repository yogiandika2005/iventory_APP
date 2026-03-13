<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\TransactionController;

Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        // Items
        Route::apiResource('items', ItemController::class);

        // Transactions
        Route::get('/transactions', [TransactionController::class, 'index']);
        Route::post('/borrow', [TransactionController::class, 'borrow']);
        Route::post('/return/{id}', [TransactionController::class, 'returnBook']);
    });
});
