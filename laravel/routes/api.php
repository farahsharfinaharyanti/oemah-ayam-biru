<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductApiController;

Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);
