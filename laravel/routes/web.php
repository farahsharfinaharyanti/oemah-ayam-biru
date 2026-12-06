<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCatalogController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('products', ProductController::class);

Route::get('/katalog', [ProductCatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');