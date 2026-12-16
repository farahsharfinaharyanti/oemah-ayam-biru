<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductApiController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderApiController;
use App\Http\Controllers\UserApiController;
use App\Http\Controllers\ApiAuthController;

// API PRODUK (GET)
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);

// API STOK (GET)
Route::get('/stocks', [StockController::class, 'apiIndex']);
Route::get('/stocks/{id}', [StockController::class, 'apiShow']);

// API PESANAN (khusus pengguna login)
Route::post('/login', [ApiAuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::get('/orders/{id}', [OrderApiController::class, 'show']);

    // API PENGGUNA (khusus Admin)
    Route::middleware('admin')->group(function () {
        Route::get('/users', [UserApiController::class, 'index']);
        Route::get('/users/{id}', [UserApiController::class, 'show']);
    });
});
