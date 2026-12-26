<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PromotionController;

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
    });