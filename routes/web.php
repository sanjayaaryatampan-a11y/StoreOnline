<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;

// Home customer
Route::get('/', [HomeController::class,'index'])->name('home')->middleware('auth');

// Login & Logout
Route::get('/login', [AuthController::class,'showLogin'])->name('login'); // nama harus 'login'
Route::get('/login', [AuthController::class,'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class,'login'])->name('login.perform');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// Register
Route::get('/register', [AuthController::class,'showRegister'])->name('register.show');
Route::post('/register', [AuthController::class,'register'])->name('register.perform');

// Produk CRUD (admin only)
Route::middleware(['auth'])->group(function() {
    Route::get('/products', [ProductController::class,'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class,'create'])->name('products.create');
    Route::post('/products', [ProductController::class,'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class,'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class,'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class,'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class,'destroy'])->name('products.destroy');
});

// Cart (customer)
Route::middleware(['auth'])->group(function() {
Route::get('/cart', [CartController::class,'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/destroy/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

});
