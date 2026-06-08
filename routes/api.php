<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OperatorController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\TopUpTransactionController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:api')->prefix('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    // refresh token berfungsi untuk minta access token baru ketika access token sudah expired tanpa harus login ulang.
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);
    Route::post('update', [AuthController::class, 'update']);

    Route::get('category/me', [CategoryController::class, 'index']);
    Route::get('operator/me', [OperatorController::class, 'index']);
    Route::get('product/me', [ProductController::class, 'index']);

    Route::get('wallet/me', [WalletController::class, 'me']);

    Route::get('top-up/me', [TopUpTransactionController::class, 'me']);
    Route::post('top-up', [TopUpTransactionController::class, 'store']);

    Route::get('transaction/me', [TransactionController::class, 'me']);
    Route::post('transaction', [TransactionController::class, 'store']);
});

Route::middleware(['auth:api', 'isAdmin'])->group(function () {
    Route::get('category/', [CategoryController::class, ('index')]);
    Route::post('category/', [CategoryController::class, ('store')]);
    Route::get('category/{id}/', [CategoryController::class, ('show')]);
    Route::put('category/{id}/', [CategoryController::class, ('update')]);
    Route::delete('category/{id}/', [CategoryController::class, ('destroy')]);

    Route::get('operator', [OperatorController::class, 'index']);
    Route::post('operator', [OperatorController::class, 'store']);
    Route::get('operator/{id}', [OperatorController::class, 'show']);
    Route::put('operator/{id}', [OperatorController::class, 'update']);
    Route::delete('operator/{id}', [OperatorController::class, 'destroy']);

    Route::get('product', [ProductController::class, 'index']);
    Route::post('product', [ProductController::class, 'store']);
    Route::get('product/{id}', [ProductController::class, 'show']);
    Route::put('product/{id}', [ProductController::class, 'update']);
    Route::delete('product/{id}', [ProductController::class, 'destroy']);

    Route::get('wallet', [WalletController::class, 'index']);

    Route::get('top-up', [TopUpTransactionController::class, 'index']);
    Route::put('top-up/{id}/approve', [TopUpTransactionController::class, 'approve']);
    Route::put('top-up/{id}/reject', [TopUpTransactionController::class, 'reject']);

    Route::get('transaction', [TransactionController::class, 'index']);
    Route::put('transaction/{id}/success', [TransactionController::class, 'success']);
    Route::put('transaction/{id}/failed', [TransactionController::class, 'failed']);

    Route::get('transaction/chart/today', [TransactionController::class, 'chartToday']);
});
