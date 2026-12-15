<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\ReviewController;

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
    $reviews = $product->reviews()
        ->with('user')
        ->latest()
        ->get();

    $averageRating = $reviews->avg('rating') ?? 0;

    return view('products.customer-show', compact(
        'product',
        'reviews',
        'averageRating'
    ));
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


// Keranjang, Checkout, dan Pesanan Pelanggan
Route::middleware('auth')->group(function () {

    // Keranjang Belanja
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang/{product}', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/keranjang/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/sukses/{order}', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    // Riwayat Pesanan Pelanggan
    Route::get('/pesanan', [CustomerOrderController::class, 'index'])
        ->name('customer.orders.index');

    Route::get('/pesanan/{order}', [CustomerOrderController::class, 'show'])
        ->name('customer.orders.show');
        // Ulasan Produk
    Route::post('/pesanan/{order}/ulasan', [ReviewController::class, 'store'])
        ->name('reviews.store');
});


// Semua CRUD admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('stocks', StockController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('users', UserController::class);
});
