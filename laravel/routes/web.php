<?php

use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('stocks', StockController::class);
Route::get('/api/stocks', [StockController::class, 'apiIndex']);
Route::get('/api/stocks/{id}', [StockController::class, 'apiShow']);