<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Welcome page - shows home page with featured content
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Contact page
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Category routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::put('/cart/{id}', [CartController::class, 'update'])
    ->where('id', '[0-9]+')
    ->name('cart.update');

// Special route for products on sale (must be BEFORE resource routes to avoid conflicts)
Route::get('/products-on-sale', [ProductController::class, 'onSale'])->name('products.on-sale');

// Resource routes - Example with products (creates all CRUD routes automatically)
Route::resource('products', ProductController::class);

// OfferController: only index y show
Route::resource('offers', OfferController::class)->only(['index', 'show']);