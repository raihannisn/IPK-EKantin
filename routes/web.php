<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminDashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [ProductController::class, 'catalog'])->name('home');

// Fallback /dashboard bawaan navbar Breeze -> otomatis arahkan sesuai role
Route::get('/dashboard', function (Request $request) {
    return redirect()->route($request->user()->dashboardRoute());
})->middleware(['auth'])->name('dashboard');

// Dashboard masing-masing role (dilindungi RoleMiddleware)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/dashboard', [DashboardController::class, 'cashier'])
        ->name('kasir.dashboard');
});

Route::middleware(['auth', 'role:dapur'])->group(function () {
    Route::get('/dapur/dashboard', [DashboardController::class, 'kitchen'])
        ->name('dapur.dashboard');
});

Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/pembeli/dashboard', [DashboardController::class, 'customer'])
        ->name('pembeli.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profil', [ProfileController::class, 'buyerEdit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'buyerUpdate'])->name('profil.update');
    Route::post('/profil/foto', [ProfileController::class, 'buyerPhoto'])->name('profil.photo');
    Route::put('/profil/password', [ProfileController::class, 'buyerPassword'])->name('profil.password');
});

require __DIR__.'/auth.php';
require __DIR__.'/master.php';
require __DIR__.'/transaction.php';