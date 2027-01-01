<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pembeli = User::where('email', 'raihannisn@ipk.test')->firstOrFail();
        $kasir = User::where('email', 'aultsaqif@ipk.test')->firstOrFail();
        $dapur = User::where('email', 'aqmal@ipk.test')->firstOrFail();

        $nasgor = Product::where('slug', 'nasi-goreng-special')->firstOrFail();
        $minuman = Product::where('slug', 'lemon-tea')->firstOrFail();
        $mieGoreng = Product::where('slug', 'mie-goreng')->firstOrFail();
        $promo = Promotion::where('code', 'IPK2026')->firstOrFail();
        $nasgorSubtotal = (float) $nasgor->price * 2;
        $minumanSubtotal = (float) $minuman->price * 2;
        $subtotal = $nasgorSubtotal + $minumanSubtotal;
        $discountAmount = $promo->calculateDiscount($subtotal);

        $cart = Cart::firstOrCreate(
            ['user_id' => $pembeli->id],
            ['status' => 'active', 'notes' => 'Bungkus terpisah']
        );

        CartItem::updateOrCreate(
            ['cart_id' => $cart->id, 'product_id' => $mieGoreng->id],
            [
                'quantity' => 1,
                'unit_price' => $mieGoreng->price,
                'subtotal' => $mieGoreng->price,
                'notes' => 'Tidak pakai sawi',
            ]
        );

        $orderNumber = 'IPK-20261222-0001';
        if (Order::where('order_number', $orderNumber)->exists()) {
            return;
        }

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $pembeli->id,
            'promotion_id' => $promo->id,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total_amount' => $subtotal - $discountAmount,
            'order_status' => 'processing',
            'notes' => 'Pedas sedang ya',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $nasgor->id,
            'product_name' => $nasgor->name,
            'product_price' => $nasgor->price,
            'quantity' => 2,
            'subtotal' => $nasgorSubtotal,
            'notes' => 'Pedas sedang',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $minuman->id,
            'product_name' => $minuman->name,
            'product_price' => $minuman->price,
            'quantity' => 2,
            'subtotal' => $minumanSubtotal,
            'notes' => 'Es sedikit',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'cash',
            'amount' => $subtotal - $discountAmount,
            'payment_status' => 'paid',
            'confirmed_by' => $kasir->id,
            'paid_at' => now()->subMinutes(10),
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'user_id' => $pembeli->id,
            'previous_status' => null,
            'new_status' => 'waiting_payment',
            'notes' => 'Pesanan dibuat oleh pembeli.',
            'changed_at' => now()->subMinutes(15),
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'user_id' => $kasir->id,
            'previous_status' => 'waiting_payment',
            'new_status' => 'confirmed',
            'notes' => 'Pembayaran tunai diterima dan dikonfirmasi kasir.',
            'changed_at' => now()->subMinutes(10),
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'user_id' => $dapur->id,
            'previous_status' => 'confirmed',
            'new_status' => 'processing',
            'notes' => 'Pesanan sedang dimasak oleh dapur.',
            'changed_at' => now()->subMinutes(5),
        ]);
    }
}
