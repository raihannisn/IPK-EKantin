<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Katalog read-only untuk Pembeli / FE
Route::get('/catalog/products', [ProductController::class, 'catalog'])->name('catalog.products.index');
Route::get('/catalog/products/{product}', [ProductController::class, 'catalogShow'])->name('catalog.products.show');

// Area manajemen Master Data (Admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/master')
    ->name('admin.master.')
    ->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('promotions', PromotionController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });