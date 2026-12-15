<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderController;


// Beranda
Route::get('/', function () {
    return view('home');
})->name('home');

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Katalog dan detail produk (publik)
Route::get('/katalog', [ProductCatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/produk/{product}', function (\App\Models\Product $product) {
    return view('products.customer-show', compact('product'));
})->name('products.customer.show');

// Halaman informasi
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->name('contact.store');

// Semua CRUD admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('stocks', StockController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('users', UserController::class);
});
