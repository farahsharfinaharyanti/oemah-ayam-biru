<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderApiController;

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

// Produk
Route::resource('products', ProductController::class);

Route::get('/produk/{product}', function (\App\Models\Product $product) {
    return view('products.customer-show', compact('product'));
})->name('products.customer.show');

Route::get('/katalog', [ProductCatalogController::class, 'index'])
    ->name('catalog.index');

// Tentang Kami dan Kontak
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->name('contact.store');

// Stok
Route::resource('stocks', StockController::class);

Route::get('/api/stocks', [StockController::class, 'apiIndex']);
Route::get('/api/stocks/{id}', [StockController::class, 'apiShow']);

// Pesanan
Route::resource('orders', OrderController::class);

Route::get('/api/orders', [OrderApiController::class, 'index']);
Route::get('/api/orders/{id}', [OrderApiController::class, 'show']);

// Pengguna khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);
});
