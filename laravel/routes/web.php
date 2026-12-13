<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderApiController;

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

// CRUD Pesanan
Route::resource('orders', OrderController::class);

// API Pesanan
Route::get('/api/orders', [OrderApiController::class, 'index']);
Route::get('/api/orders/{id}', [OrderApiController::class, 'show']);