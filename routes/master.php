<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MasterDataCsvController;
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
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('promotions', PromotionController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);

        // Export & Import CSV Master Data
        Route::prefix('csv')->name('csv.')->group(function () {
            Route::get('categories/export', [MasterDataCsvController::class, 'exportCategories'])->name('categories.export');
            Route::post('categories/import', [MasterDataCsvController::class, 'importCategories'])->name('categories.import');

            Route::get('products/export', [MasterDataCsvController::class, 'exportProducts'])->name('products.export');
            Route::post('products/import', [MasterDataCsvController::class, 'importProducts'])->name('products.import');

            Route::get('promotions/export', [MasterDataCsvController::class, 'exportPromotions'])->name('promotions.export');
            Route::get('users/export', [MasterDataCsvController::class, 'exportUsers'])->name('users.export');
        });
    });