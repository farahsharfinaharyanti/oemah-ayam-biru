<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\StockController;

// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// CRUD Produk
Route::resource('products', ProductController::class);

// Katalog Produk
Route::get('/katalog', [ProductCatalogController::class, 'index'])
    ->name('catalog.index');

// About Us
Route::get('/about', function () {
    return view('about');
})->name('about');

// Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// CRUD Stok
Route::resource('stocks', StockController::class);

// API Stok
Route::get('/api/stocks', [StockController::class, 'apiIndex']);
Route::get('/api/stocks/{id}', [StockController::class, 'apiShow']);