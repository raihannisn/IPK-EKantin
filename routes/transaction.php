<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\StaffWorkspaceController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/items', [CartController::class, 'store'])->name('items.store');
        Route::patch('/items/{cartItem}', [CartController::class, 'update'])->name('items.update');
        Route::delete('/items/{cartItem}', [CartController::class, 'destroy'])->name('items.destroy');
        Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
        Route::post('/promo', [CartController::class, 'applyPromo'])->name('promo.apply');
        Route::delete('/promo', [CartController::class, 'removePromo'])->name('promo.remove');
    });

    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/orders/{order}/pay/qris', [PaymentController::class, 'payQris'])->name('orders.pay.qris');
});

Route::middleware(['auth', 'role:pembeli,kasir,admin'])->group(function () {
    Route::post('/orders/{order}/payment/sync', [PaymentController::class, 'syncStatus'])->name('orders.payment.sync');
});

Route::middleware(['auth', 'role:kasir,admin'])->group(function () {
    Route::post('/orders/{order}/pay/cash/confirm', [PaymentController::class, 'confirmCash'])->name('orders.pay.cash.confirm');
});

// Webhook publik dari server Midtrans (CSRF dikecualikan di bootstrap/app.php)
Route::post('/webhooks/midtrans', [MidtransWebhookController::class, 'handle'])->name('webhooks.midtrans');

Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])
        ->middleware('role:pembeli,kasir,dapur,admin')
        ->name('orders.index');

    Route::get('/orders/kitchen', [OrderController::class, 'kitchenQueue'])
        ->middleware('role:dapur,admin')
        ->name('orders.kitchen');

    Route::get('/orders/cash-pending', [OrderController::class, 'pendingCashPayments'])
        ->middleware('role:kasir,admin')
        ->name('orders.cash.pending');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->middleware('role:pembeli,kasir,dapur,admin')
        ->name('orders.show');

    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->middleware('role:dapur,kasir,admin')
        ->name('orders.status.update');

    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->middleware('role:pembeli,kasir,admin')
        ->name('orders.cancel');
});

// Workspace Kasir (FE + BE terintegrasi)
Route::middleware(['auth', 'role:kasir,admin'])
    ->prefix('cashier')
    ->name('cashier.')
    ->group(function () {
        Route::get('/dashboard', [StaffWorkspaceController::class, 'cashierDashboard'])->name('dashboard');
        Route::get('/pesanan', [StaffWorkspaceController::class, 'cashierOrders'])->name('orders');
        Route::get('/pesanan/{order}', [StaffWorkspaceController::class, 'cashierOrderDetail'])->name('orders.show');
        Route::get('/pesanan/{order}/struk', [StaffWorkspaceController::class, 'cashierOrderReceipt'])->name('orders.receipt');
        Route::get('/riwayat', [StaffWorkspaceController::class, 'cashierHistory'])->name('history');
    });

// Workspace Dapur (FE + BE terintegrasi)
Route::middleware(['auth', 'role:dapur,admin'])
    ->prefix('kitchen')
    ->name('kitchen.')
    ->group(function () {
        Route::get('/antrean', [StaffWorkspaceController::class, 'kitchenQueue'])->name('queue');
        Route::get('/detail/{order?}', [StaffWorkspaceController::class, 'kitchenDetail'])->name('detail');
        Route::get('/riwayat', [StaffWorkspaceController::class, 'kitchenHistory'])->name('history');
    });