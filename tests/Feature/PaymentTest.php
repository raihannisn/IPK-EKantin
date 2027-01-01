<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private const TEST_SERVER_KEY = 'SB-Mid-server-test-key-12345';

    private Role $pembeliRole;
    private Role $kasirRole;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('midtrans.server_key', self::TEST_SERVER_KEY);
        config()->set('midtrans.client_key', 'SB-Mid-client-test-key-12345');
        config()->set('midtrans.is_production', false);
        config()->set('midtrans.expiry_minutes', 15);

        $this->pembeliRole = Role::create([
            'name' => 'Pembeli',
            'slug' => 'pembeli',
        ]);

        $this->kasirRole = Role::create([
            'name' => 'Kasir',
            'slug' => 'kasir',
        ]);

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
            'name' => ucfirst($username),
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

    private function checkoutOrder(User $pembeli, Product $product, int $qty, string $paymentMethod): Order
    {
        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => $qty,
            ])
            ->assertCreated();

        $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), [
                'payment_method' => $paymentMethod,
            ])
            ->assertCreated();

        return Order::latest('id')->firstOrFail();
    }

    private function makeMidtransSignature(string $orderNumber, string $statusCode, string $grossAmount): string
    {
        return hash('sha512', $orderNumber.$statusCode.$grossAmount.self::TEST_SERVER_KEY);
    }

    public function test_pembeli_dapat_membuat_snap_token_qris_sandbox_dan_terlindungi_idor(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-sandbox-001',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-sandbox-001',
            ], 201),
        ]);

        $pembeliA = $this->createUser($this->pembeliRole, 'pembeli_qris_a');
        $pembeliB = $this->createUser($this->pembeliRole, 'pembeli_qris_b');
        $product = $this->createProduct('Mie Ayam Bakso', 'mie-ayam-bakso', 20000, 10);

        $order = $this->checkoutOrder($pembeliA, $product, 2, 'qris');

        // Pembeli B tidak boleh membayar order milik Pembeli A
        $this->actingAs($pembeliB)
            ->postJson(route('orders.pay.qris', $order))
            ->assertForbidden();

        // Pembeli A meminta snap_token pertama kali
        $this->actingAs($pembeliA)
            ->postJson(route('orders.pay.qris', $order))
            ->assertOk()
            ->assertJsonPath('snap_token', 'snap-token-sandbox-001')
            ->assertJsonPath('is_production', false);

        $payment = Payment::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('snap-token-sandbox-001', $payment->snap_token);
        $this->assertNotNull($payment->expired_at);

        // Permintaan kedua sebelum expired harus memakai ulang token tanpa menembak Midtrans lagi
        $this->actingAs($pembeliA)
            ->postJson(route('orders.pay.qris', $order))
            ->assertOk()
            ->assertJsonPath('snap_token', 'snap-token-sandbox-001');

        Http::assertSentCount(1);
    }

    public function test_webhook_midtrans_settlement_melunasi_pembayaran_dan_idempoten(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_settle');
        $product = $this->createProduct('Rawon Daging', 'rawon-daging', 30000, 10);
        $order = $this->checkoutOrder($pembeli, $product, 2, 'qris');

        $grossAmount = '60000.00';
        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'transaction_id' => 'midtrans-trx-001',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $this->makeMidtransSignature($order->order_number, '200', $grossAmount),
        ];

        $this->postJson(route('webhooks.midtrans'), $payload)
            ->assertOk()
            ->assertJsonPath('payment_status', 'paid')
            ->assertJsonPath('order_status', 'confirmed');

        $order->refresh();
        $payment = $order->payments()->firstOrFail();

        $this->assertSame('confirmed', $order->order_status);
        $this->assertSame('paid', $payment->payment_status);
        $this->assertSame('midtrans-trx-001', $payment->transaction_id);
        $this->assertNotNull($payment->paid_at);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'previous_status' => 'waiting_payment',
            'new_status' => 'confirmed',
        ]);

        // Webhook susulan (misal telat kirim expire) tidak boleh menurunkan status yang sudah lunas
        $lateExpirePayload = [
            ...$payload,
            'status_code' => '202',
            'transaction_status' => 'expire',
            'signature_key' => $this->makeMidtransSignature($order->order_number, '202', $grossAmount),
        ];

        $this->postJson(route('webhooks.midtrans'), $lateExpirePayload)
            ->assertOk()
            ->assertJsonPath('payment_status', 'paid')
            ->assertJsonPath('order_status', 'confirmed');

        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_webhook_midtrans_expire_membatalkan_order_dan_mengembalikan_stok(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_expire');
        $product = $this->createProduct('Soto Betawi', 'soto-betawi', 28000, 10);
        $order = $this->checkoutOrder($pembeli, $product, 3, 'qris');

        // Setelah checkout, stok sementara berkurang dari 10 -> 7
        $this->assertSame(7, $product->fresh()->stock);

        $grossAmount = '84000.00';
        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '202',
            'gross_amount' => $grossAmount,
            'transaction_id' => 'midtrans-trx-expire',
            'transaction_status' => 'expire',
            'payment_type' => 'qris',
            'signature_key' => $this->makeMidtransSignature($order->order_number, '202', $grossAmount),
        ];

        $this->postJson(route('webhooks.midtrans'), $payload)
            ->assertOk()
            ->assertJsonPath('payment_status', 'expired')
            ->assertJsonPath('order_status', 'cancelled');

        // Stok wajib kembali utuh ke 10
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame('cancelled', $order->fresh()->order_status);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'previous_status' => 'waiting_payment',
            'new_status' => 'cancelled',
        ]);
    }

    public function test_webhook_midtrans_dengan_signature_palsu_ditolak(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_fake_sig');
        $product = $this->createProduct('Gado-Gado', 'gado-gado', 18000, 10);
        $order = $this->checkoutOrder($pembeli, $product, 1, 'qris');

        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '18000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'signature-abal-abal',
        ])->assertForbidden();

        $this->assertSame('waiting_payment', $order->fresh()->order_status);
        $this->assertSame('pending', $order->payments()->firstOrFail()->payment_status);
    }

    public function test_sinkronisasi_status_core_api_memperbarui_status_pembayaran(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_sync');
        $product = $this->createProduct('Nasi Uduk', 'nasi-uduk', 15000, 10);
        $order = $this->checkoutOrder($pembeli, $product, 2, 'qris');

        Http::fake([
            "https://api.sandbox.midtrans.com/v2/{$order->order_number}/status" => Http::response([
                'order_id' => $order->order_number,
                'status_code' => '200',
                'gross_amount' => '30000.00',
                'transaction_id' => 'midtrans-sync-001',
                'transaction_status' => 'settlement',
            ], 200),
        ]);

        $this->actingAs($pembeli)
            ->postJson(route('orders.payment.sync', $order))
            ->assertOk()
            ->assertJsonPath('payment.payment_status', 'paid');

        $this->assertSame('confirmed', $order->fresh()->order_status);
    }

    public function test_kasir_dapat_konfirmasi_pembayaran_tunai_dan_pembeli_ditolak(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_cash');
        $kasir = $this->createUser($this->kasirRole, 'kasir_utama');
        $product = $this->createProduct('Ayam Geprek', 'ayam-geprek', 22000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 2, 'cash');

        // Pembeli tidak boleh mengonfirmasi tunai sendiri
        $this->actingAs($pembeli)
            ->postJson(route('orders.pay.cash.confirm', $order))
            ->assertForbidden();

        // Kasir mengonfirmasi pembayaran tunai
        $this->actingAs($kasir)
            ->postJson(route('orders.pay.cash.confirm', $order), [
                'notes' => 'Dibayar pas Rp44.000 di meja kasir.',
            ])
            ->assertOk()
            ->assertJsonPath('payment.payment_status', 'paid')
            ->assertJsonPath('payment.confirmed_by', $kasir->id);

        $order->refresh();
        $payment = $order->payments()->firstOrFail();

        $this->assertSame('confirmed', $order->order_status);
        $this->assertSame('paid', $payment->payment_status);
        $this->assertSame($kasir->id, $payment->confirmed_by);
        $this->assertNotNull($payment->paid_at);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $kasir->id,
            'previous_status' => 'waiting_payment',
            'new_status' => 'confirmed',
        ]);
    }
}