<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\StockController;

// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// CRUD Produk
Route::resource('products', ProductController::class);

// Detail Produk khusus pelanggan
Route::get('/produk/{product}', function (\App\Models\Product $product) {
    return view('products.customer-show', compact('product'));
})->name('products.customer.show');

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
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->name('contact.store');

// CRUD Stok
Route::resource('stocks', StockController::class);

// API Stok
Route::get('/api/stocks', [StockController::class, 'apiIndex']);
Route::get('/api/stocks/{id}', [StockController::class, 'apiShow']);