<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private Role $pembeliRole;
    private Role $kasirRole;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pembeliRole = Role::create([
            'name' => 'Pembeli',
            'slug' => 'pembeli',
        ]);

        $this->kasirRole = Role::create([
            'name' => 'Kasir',
            'slug' => 'kasir',
        ]);

        $this->category = Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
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
        // stock sengaja tidak masuk $fillable, jadi set secara eksplisit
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

    public function test_pembeli_dapat_kelola_keranjang_dan_terlindungi_dari_idor(): void
    {
        $pembeliA = $this->createUser($this->pembeliRole, 'pembeli_a');
        $pembeliB = $this->createUser($this->pembeliRole, 'pembeli_b');
        $product = $this->createProduct('Ayam Bakar Madu', 'ayam-bakar-madu', 25000, 10);

        // Tambah ke keranjang Pembeli A
        $this->actingAs($pembeliA)
            ->postJson(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
                'notes' => 'Sambal pisah',
            ])
            ->assertCreated();

        $cartItem = CartItem::firstOrFail();
        $this->assertSame(2, $cartItem->quantity);
        $this->assertEquals(50000.00, (float) $cartItem->subtotal);

        // Pembeli B mencoba ubah & hapus item milik Pembeli A -> wajib 403
        $this->actingAs($pembeliB)
            ->patchJson(route('cart.items.update', $cartItem), ['quantity' => 5])
            ->assertForbidden();

        $this->actingAs($pembeliB)
            ->deleteJson(route('cart.items.destroy', $cartItem))
            ->assertForbidden();

        // Pembeli A update quantity sendiri -> sukses
        $this->actingAs($pembeliA)
            ->patchJson(route('cart.items.update', $cartItem), ['quantity' => 3])
            ->assertOk();

        $this->assertSame(3, $cartItem->fresh()->quantity);
        $this->assertEquals(75000.00, (float) $cartItem->fresh()->subtotal);
    }

    public function test_checkout_memakai_harga_terbaru_promo_snapshot_dan_mengurangi_stok(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_checkout');
        $product = $this->createProduct('Nasi Goreng Spesial', 'nasi-goreng-spesial', 25000, 10);

        $promo = Promotion::create([
            'code' => 'HEMAT10',
            'name' => 'Diskon 10%',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'min_order_amount' => 50000,
            'max_discount' => 15000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
            'is_active' => true,
        ]);

        // 1. Masukkan 2 item saat harga masih Rp25.000 (subtotal keranjang Rp50.000)
        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
                'notes' => 'Tanpa acar',
            ])
            ->assertCreated();

        // 2. Terapkan promo (pakai huruf kecil untuk cek normalisasi strtoupper)
        $this->actingAs($pembeli)
            ->postJson(route('cart.promo.apply'), ['code' => 'hemat10'])
            ->assertOk();

        // 3. Simulasi Admin menaikkan harga produk jadi Rp30.000 SEBELUM checkout
        $product->update(['price' => 30000]);

        // 4. Checkout via QRIS
        $response = $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), [
                'payment_method' => 'qris',
                'notes' => 'Tolong cepat ya',
            ])
            ->assertCreated();

        // Hitung ulang: 2 x Rp30.000 = Rp60.000; diskon 10% = Rp6.000; total = Rp54.000
        $order = Order::firstOrFail();
        $this->assertEquals(60000.00, (float) $order->subtotal);
        $this->assertEquals(6000.00, (float) $order->discount_amount);
        $this->assertEquals(54000.00, (float) $order->total_amount);
        $this->assertSame('waiting_payment', $order->order_status);
        $this->assertSame($promo->id, $order->promotion_id);

        // Stok berkurang dari 10 -> 8
        $this->assertSame(8, $product->fresh()->stock);

        // Payment & OrderStatusHistory tercatat
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'payment_status' => 'pending',
            'amount' => 54000.00,
        ]);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $pembeli->id,
            'previous_status' => null,
            'new_status' => 'waiting_payment',
        ]);

        // Keranjang kosong & status checked_out
        $cart = Cart::where('user_id', $pembeli->id)->firstOrFail();
        $this->assertSame('checked_out', $cart->status);
        $this->assertNull($cart->promotion_id);
        $this->assertSame(0, $cart->items()->count());

        // 5. Simulasi Admin ubah nama & harga produk SETELAH checkout -> snapshot harus tetap utuh
        $product->update([
            'name' => 'Nasi Goreng Sultan Baru',
            'price' => 45000,
        ]);

        $orderItem = OrderItem::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('Nasi Goreng Spesial', $orderItem->product_name);
        $this->assertEquals(30000.00, (float) $orderItem->product_price);
        $this->assertEquals(60000.00, (float) $orderItem->subtotal);

        $response->assertJsonPath('order.order_number', $order->order_number);
    }

    public function test_pembeli_bisa_belanja_lagi_setelah_checkout_tanpa_konflik_unique_cart(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_repeat');
        $product = $this->createProduct('Es Teh Manis', 'es-teh-manis', 8000, 20);

        // Transaksi 1
        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertCreated();

        $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertCreated();

        // Transaksi 2 -> keranjang yang sama harus otomatis aktif kembali
        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertCreated();

        $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertCreated();

        $this->assertSame(1, Cart::where('user_id', $pembeli->id)->count());
        $this->assertSame(2, Order::where('user_id', $pembeli->id)->count());
        $this->assertSame(17, $product->fresh()->stock);
    }

    public function test_checkout_rollback_penuh_jika_stok_item_kedua_tidak_cukup(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_rollback');
        $productA = $this->createProduct('Sate Ayam', 'sate-ayam', 20000, 5);
        $productB = $this->createProduct('Sop Buntut', 'sop-buntut', 35000, 5);

        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), ['product_id' => $productA->id, 'quantity' => 2])
            ->assertCreated();

        $this->actingAs($pembeli)
            ->postJson(route('cart.items.store'), ['product_id' => $productB->id, 'quantity' => 3])
            ->assertCreated();

        // Simulasi stok Product B tiba-tiba habis dibeli orang lain sebelum checkout
        $productB->stock = 1;
        $productB->save();

        $this->actingAs($pembeli)
            ->postJson(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cart']);

        // Pastikan DB transaction rollback 100%
        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
        $this->assertSame(0, Payment::count());
        $this->assertSame(0, OrderStatusHistory::count());
        $this->assertSame(5, $productA->fresh()->stock);
        $this->assertSame(1, $productB->fresh()->stock);

        $cart = Cart::where('user_id', $pembeli->id)->firstOrFail();
        $this->assertSame('active', $cart->status);
        $this->assertSame(2, $cart->items()->count());
    }

    public function test_role_non_pembeli_ditolak_mengakses_keranjang_dan_checkout(): void
    {
        $kasir = $this->createUser($this->kasirRole, 'kasir_test');

        $this->actingAs($kasir)
            ->getJson(route('cart.index'))
            ->assertForbidden();

        $this->actingAs($kasir)
            ->postJson(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertForbidden();
    }
}