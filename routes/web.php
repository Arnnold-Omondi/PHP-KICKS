<?php

use App\Http\Controllers\AdminShoeController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreHomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page 1: Storefront Home Page
Route::get('/', [StoreHomeController::class, 'index'])->name('home.index');

// Page 2: Public Products Catalog & Single Shoe Detail Page
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{shoe}', [ProductController::class, 'show'])->name('products.show');

// Authentication routes (login, register, logout, password reset)
Auth::routes();

// Post-login user dashboard route
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Admin-only routes (requires both authentication and is_admin === true)
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Shoe Inventory CRUD
        Route::resource('shoes', AdminShoeController::class)->except(['show']);

        // Registered User Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });