<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserApiController;

// ========================================
// API CRUD PENGGUNA
// ========================================

Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    // GET semua pengguna
    Route::get('/users', [UserApiController::class, 'index']);

    // GET pengguna berdasarkan ID
    Route::get('/users/{id}', [UserApiController::class, 'show']);

});
