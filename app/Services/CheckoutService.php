<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly OrderNotificationService $notificationService = new OrderNotificationService()
    ) {}

    public function checkout(
        User $user,
        string $paymentMethod,
        ?string $notes = null,
        ?string $promoCode = null
    ): Order {
        return DB::transaction(function () use ($user, $paymentMethod, $notes, $promoCode) {
            // kunci keranjang user agar tidak terjadi double checkout
            $cart = Cart::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->status !== 'active') {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja kamu masih kosong.',
                ]);
            }

            $cartItems = $cart->items()
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja kamu masih kosong.',
                ]);
            }

            // kunci semua produk terkait secara berurutan
            $productIds = $cartItems->pluck('product_id')->unique()->sort()->values();
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // validasi ketersediaan, stok, & hitung subtotal dari harga ASLI DB
            $subtotal = 0.0;
            $requestedQty = [];
            $orderItemsPayload = [];
            $stockDecrements = [];

            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);

                if (! $product || ! $product->is_available) {
                    $name = $product?->name ?? 'Salah satu produk';

                    throw ValidationException::withMessages([
                        'cart' => "{$name} sudah tidak tersedia. Hapus dari keranjang untuk melanjutkan.",
                    ]);
                }

                $requestedQty[$product->id] = ($requestedQty[$product->id] ?? 0) + $item->quantity;

                if ($requestedQty[$product->id] > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $itemSubtotal = round($unitPrice * $item->quantity, 2);
                $subtotal += $itemSubtotal;

                // snapshot nama & harga produk saat transaksi terjadi
                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $unitPrice,
                    'quantity' => $item->quantity,
                    'subtotal' => $itemSubtotal,
                    'notes' => $item->notes,
                ];

                $stockDecrements[$product->id] = ($stockDecrements[$product->id] ?? 0) + $item->quantity;
            }

            $subtotal = round($subtotal, 2);

            // validasi ulang promo (kode baru dari checkout atau promo yang sudah di keranjang)
            $promotion = null;

            if (filled($promoCode)) {
                $promotion = Promotion::where('code', strtoupper(trim($promoCode)))->first();

                if (! $promotion) {
                    throw ValidationException::withMessages([
                        'promo_code' => 'Kode promo tidak ditemukan.',
                    ]);
                }
            } elseif ($cart->promotion_id !== null) {
                $promotion = Promotion::find($cart->promotion_id);
            }

            $discountAmount = 0.0;

            if ($promotion) {
                if (! $promotion->isCurrentlyActive()) {
                    throw ValidationException::withMessages([
                        'promo_code' => "Promo {$promotion->code} sudah tidak berlaku.",
                    ]);
                }

                if ($subtotal < (float) $promotion->min_order_amount) {
                    $minFormatted = number_format((float) $promotion->min_order_amount, 0, ',', '.');

                    throw ValidationException::withMessages([
                        'promo_code' => "Minimal belanja untuk promo {$promotion->code} adalah Rp{$minFormatted}.",
                    ]);
                }

                $discountAmount = $promotion->calculateDiscount($subtotal);
            }

            $totalAmount = round(max(0, $subtotal - $discountAmount), 2);

            // Buat record Order
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'promotion_id' => $promotion?->id,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'order_status' => 'waiting_payment',
                'notes' => $notes ?? $cart->notes,
            ]);

            // Simpan OrderItem (snapshot) & kurangi stok secara atomik
            $order->items()->createMany($orderItemsPayload);

            foreach ($stockDecrements as $productId => $qty) {
                $products->get($productId)->decrement('stock', $qty);
            }

            // Buat record Payment awal
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'amount' => $totalAmount,
                'payment_status' => 'pending',
                'transaction_id' => null,
                'snap_token' => null,
                'confirmed_by' => null,
                'paid_at' => null,
                'expired_at' => null,
                'gateway_payload' => null,
            ]);

            // Catat histori status awal pesanan
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'previous_status' => null,
                'new_status' => 'waiting_payment',
                'notes' => $paymentMethod === 'cash'
                    ? 'Pesanan dibuat, menunggu pembayaran tunai di kasir.'
                    : 'Pesanan dibuat, menunggu pembayaran QRIS.',
                'changed_at' => now(),
            ]);

            // Kosongkan isi keranjang & tandai checked_out (tanpa hapus baris carts)
            $cart->items()->delete();
            $cart->update([
                'status' => 'checked_out',
                'promotion_id' => null,
                'notes' => null,
            ]);

            $loadedOrder = $order->load(['user', 'items', 'payments', 'promotion', 'statusHistories']);

            $this->notificationService->sendOrderCreated($loadedOrder);

            return $loadedOrder;
        }, 3);
    }

    private function generateOrderNumber(): string
    {
        $prefix = 'IPK-'.now()->format('Ymd').'-';

        do {
            $orderNumber = $prefix.Str::upper(Str::random(6));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}