<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Fallback /dashboard bawaan navbar Breeze -> otomatis arahkan sesuai role
Route::get('/dashboard', function (Request $request) {
    return redirect()->route($request->user()->dashboardRoute());
})->middleware(['auth'])->name('dashboard');

// Dashboard masing-masing role (dilindungi RoleMiddleware)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', fn () => view('dashboard', ['roleLabel' => 'Admin']))
        ->name('admin.dashboard');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/dashboard', fn () => view('dashboard', ['roleLabel' => 'Kasir']))
        ->name('kasir.dashboard');
});

Route::middleware(['auth', 'role:dapur'])->group(function () {
    Route::get('/dapur/dashboard', fn () => view('dashboard', ['roleLabel' => 'Dapur']))
        ->name('dapur.dashboard');
});

Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/pembeli/dashboard', fn () => view('dashboard', ['roleLabel' => 'Pembeli']))
        ->name('pembeli.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/master.php';
require __DIR__.'/transaction.php';