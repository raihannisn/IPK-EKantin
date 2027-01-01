<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Notifications\OrderCreatedNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Notifications\PaymentConfirmedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    private Role $kasirRole;
    private Role $dapurRole;
    private Role $pembeliRole;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kasirRole = Role::create(['name' => 'Kasir', 'slug' => 'kasir']);
        $this->dapurRole = Role::create(['name' => 'Petugas Dapur', 'slug' => 'dapur']);
        $this->pembeliRole = Role::create(['name' => 'Pembeli', 'slug' => 'pembeli']);

        $this->category = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
            'is_active' => true,
        ]);
    }

    private function createUser(Role $role, string $username): User
    {
        return User::create([
            'role_id' => $role->id,
            'name' => ucfirst(str_replace('_', ' ', $username)),
            'username' => $username,
            'email' => "{$username}@example.com",
            'password' => 'password123',
            'is_active' => true,
        ]);
    }

    private function createProduct(string $name, string $slug, float $price, int $stock): Product
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => $name,
            'slug' => $slug,
            'price' => $price,
            'is_available' => true,
        ]);

        $product->stock = $stock;
        $product->save();

        return $product;
    }

    private function checkoutOrder(User $pembeli, Product $product, int $qty, string $method = 'cash'): Order
    {
        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => $qty,
            ])
            ->assertCreated();

        $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), [
                'payment_method' => $method,
            ])
            ->assertCreated();

        return Order::latest('id')->firstOrFail();
    }

    public function test_checkout_berhasil_mengirim_email_pesanan_baru_dan_rollback_tidak_mengirim(): void
    {
        Notification::fake();

        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_mail_checkout');
        $product = $this->createProduct('Nasi Kuning', 'nasi-kuning', 20000, 2);

        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertCreated();

        // Turunkan stok sebelum checkout agar transaksi rollback
        $product->forceFill(['stock' => 1])->save();
        
        $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertUnprocessable();

        Notification::assertNothingSent();

        // Pulihkan stok lalu checkout -> notifikasi terkirim
        $product->forceFill(['stock' => 5])->save();

        $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertCreated();

        $order = Order::latest('id')->firstOrFail();

        Notification::assertSentTo(
            $pembeli,
            OrderCreatedNotification::class,
            function (OrderCreatedNotification $notification) use ($order, $pembeli): bool {
                $mail = $notification->toMail($pembeli);

                return $notification->order->id === $order->id
                    && str_contains((string) $mail->subject, $order->order_number);
            }
        );
    }

    public function test_konfirmasi_tunai_dan_update_status_dapur_mengirim_notifikasi_sesuai_tahap(): void
    {
        Notification::fake();

        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_mail_flow');
        $kasir = $this->createUser($this->kasirRole, 'kasir_mail_flow');
        $dapur = $this->createUser($this->dapurRole, 'dapur_mail_flow');
        $product = $this->createProduct('Ayam Geprek', 'ayam-geprek', 23000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 1, 'cash');

        $this->actingAs($kasir)
            ->postJson(route('orders.pay.cash.confirm', $order))
            ->assertOk();

        Notification::assertSentTo(
            $pembeli,
            PaymentConfirmedNotification::class,
            fn (PaymentConfirmedNotification $n) => $n->order->id === $order->id
                && $n->payment->payment_status === 'paid'
        );

        $this->actingAs($dapur)
            ->patchJson(route('orders.status.update', $order), [
                'status' => 'processing',
                'notes' => 'Sedang digoreng.',
            ])
            ->assertOk();

        $this->actingAs($dapur)
            ->patchJson(route('orders.status.update', $order), [
                'status' => 'ready',
                'notes' => 'Ambil di loket 2.',
            ])
            ->assertOk();

        $this->actingAs($kasir)
            ->patchJson(route('orders.status.update', $order), [
                'status' => 'completed',
            ])
            ->assertOk();

        Notification::assertSentToTimes($pembeli, OrderStatusUpdatedNotification::class, 3);
        Notification::assertSentTo(
            $pembeli,
            OrderStatusUpdatedNotification::class,
            function (OrderStatusUpdatedNotification $n) use ($pembeli): bool {
                if ($n->newStatus !== 'ready') {
                    return false;
                }

                $mail = $n->toMail($pembeli);

                return str_contains((string) $mail->subject, 'Siap Diambil');
            }
        );
    }

    public function test_pembatalan_pesanan_manual_mengirim_notifikasi_pembatalan(): void
    {
        Notification::fake();

        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_mail_cancel');
        $product = $this->createProduct('Mie Ayam', 'mie-ayam', 16000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 1, 'cash');

        $this->actingAs($pembeli)
            ->postJson(route('orders.cancel', $order), [
                'notes' => 'Ganti pesanan lain.',
            ])
            ->assertOk();

        Notification::assertSentTo(
            $pembeli,
            OrderStatusUpdatedNotification::class,
            fn (OrderStatusUpdatedNotification $n) => $n->order->id === $order->id
                && $n->previousStatus === 'waiting_payment'
                && $n->newStatus === 'cancelled'
        );
    }

    public function test_webhook_midtrans_settlement_idempoten_hanya_kirim_email_lunas_sekali(): void
    {
        Notification::fake();
        config(['midtrans.server_key' => 'SB-Mid-server-unit-test']);

        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_mail_qris');
        $product = $this->createProduct('Kopi Susu', 'kopi-susu', 15000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 2, 'qris');
        $grossAmount = '30000.00';
        $statusCode = '200';
        $signature = hash('sha512', $order->order_number . $statusCode . $grossAmount . 'SB-Mid-server-unit-test');

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-qris-mail-001',
            'signature_key' => $signature,
        ];

        $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();
        $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();

        Notification::assertSentToTimes($pembeli, PaymentConfirmedNotification::class, 1);
    }

    public function test_webhook_midtrans_expire_mengirim_notifikasi_pembatalan(): void
    {
        Notification::fake();
        config(['midtrans.server_key' => 'SB-Mid-server-unit-test']);

        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_mail_expire');
        $product = $this->createProduct('Teh Tarik', 'teh-tarik', 12000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 1, 'qris');
        $grossAmount = '12000.00';
        $statusCode = '200';
        $signature = hash('sha512', $order->order_number . $statusCode . $grossAmount . 'SB-Mid-server-unit-test');

        $this->postJson(route('webhooks.midtrans'), [ 
            'order_id' => $order->order_number,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'expire',
            'transaction_id' => 'trx-qris-expire-001',
            'signature_key' => $signature,
        ])->assertOk();

        Notification::assertSentTo(
            $pembeli,
            OrderStatusUpdatedNotification::class,
            fn (OrderStatusUpdatedNotification $n) => $n->order->id === $order->id
                && $n->newStatus === 'cancelled'
        );
    }
}