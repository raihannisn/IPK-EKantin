<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminWorkspaceController;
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

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/analisis', [AdminWorkspaceController::class, 'analytics'])->name('analytics');

        Route::get('/produk', [AdminWorkspaceController::class, 'products'])->name('products.index');
        Route::post('/produk', [AdminWorkspaceController::class, 'storeProduct'])->name('products.store');
        Route::put('/produk/{product}', [AdminWorkspaceController::class, 'updateProduct'])->name('products.update');
        Route::delete('/produk/{product}', [AdminWorkspaceController::class, 'destroyProduct'])->name('products.destroy');

        Route::get('/pengguna', [AdminWorkspaceController::class, 'users'])->name('users.index');
        Route::post('/pengguna', [AdminWorkspaceController::class, 'storeUser'])->name('users.store');
        Route::put('/pengguna/{user}', [AdminWorkspaceController::class, 'updateUser'])->name('users.update');
        Route::patch('/pengguna/{user}/toggle', [AdminWorkspaceController::class, 'toggleUser'])->name('users.toggle');

        Route::get('/promosi', [AdminWorkspaceController::class, 'promotions'])->name('promotions.index');
        Route::post('/promosi', [AdminWorkspaceController::class, 'storePromotion'])->name('promotions.store');
        Route::put('/promosi/{promotion}', [AdminWorkspaceController::class, 'updatePromotion'])->name('promotions.update');
        Route::delete('/promosi/{promotion}', [AdminWorkspaceController::class, 'destroyPromotion'])->name('promotions.destroy');

        Route::get('/riwayat', [AdminWorkspaceController::class, 'history'])->name('history');
        Route::get('/riwayat/export', [MasterDataCsvController::class, 'exportOrderReport'])->name('history.export');
    });
