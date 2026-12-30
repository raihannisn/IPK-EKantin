<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;
    private Role $kasirRole;
    private Role $dapurRole;
    private Role $pembeliRole;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $this->kasirRole = Role::create(['name' => 'Kasir', 'slug' => 'kasir']);
        $this->dapurRole = Role::create(['name' => 'Petugas Dapur', 'slug' => 'dapur']);
        $this->pembeliRole = Role::create(['name' => 'Pembeli', 'slug' => 'pembeli']);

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

    private function checkoutOrder(User $pembeli, Product $product, int $qty, string $paymentMethod = 'cash'): Order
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

    public function test_alur_penuh_status_pesanan_dapur_dan_kasir_tercatat_di_histori(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_flow');
        $kasir = $this->createUser($this->kasirRole, 'kasir_flow');
        $dapur = $this->createUser($this->dapurRole, 'dapur_flow');
        $product = $this->createProduct('Nasi Goreng Spesial', 'nasi-goreng-spesial', 25000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 2, 'cash');

        // Kasir konfirmasi tunai -> order menjadi confirmed
        $this->actingAs($kasir)
            ->postJson(route('orders.pay.cash.confirm', $order))
            ->assertOk();

        // Petugas dapur melihat antrean dapur
        $this->actingAs($dapur)
            ->getJson(route('orders.kitchen'))
            ->assertOk()
            ->assertJsonPath('orders.data.0.id', $order->id);

        // Dapur ubah confirmed -> processing
        $this->actingAs($dapur)
            ->patchJson(route('orders.status.update', $order), [
                'status' => 'processing',
                'notes' => 'Sedang dimasak di dapur.',
            ])
            ->assertOk()
            ->assertJsonPath('order.order_status', 'processing')
            ->assertJsonPath('allowed_next_statuses.0', 'ready');

        // Dapur ubah processing -> ready
        $this->actingAs($dapur)
            ->patchJson(route('orders.status.update', $order), [
                'status' => 'ready',
                'notes' => 'Siap diambil di konter.',
            ])
            ->assertOk()
            ->assertJsonPath('order.order_status', 'ready');

        // Kasir konfirmasi pengambilan ready -> completed
        $this->actingAs($kasir)
            ->patchJson(route('orders.status.update', $order), [
                'status' => 'completed',
                'notes' => 'Pesanan sudah diserahkan ke pembeli.',
            ])
            ->assertOk()
            ->assertJsonPath('order.order_status', 'completed');

        $order->refresh();
        $this->assertNotNull($order->completed_at);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $dapur->id,
            'previous_status' => 'confirmed',
            'new_status' => 'processing',
        ]);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $dapur->id,
            'previous_status' => 'processing',
            'new_status' => 'ready',
        ]);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $kasir->id,
            'previous_status' => 'ready',
            'new_status' => 'completed',
        ]);
    }

    public function test_pesanan_belum_lunas_ditolak_masuk_dapur_dan_transisi_ilegal_ditolak(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_unpaid');
        $kasir = $this->createUser($this->kasirRole, 'kasir_unpaid');
        $dapur = $this->createUser($this->dapurRole, 'dapur_unpaid');
        $product = $this->createProduct('Mie Goreng', 'mie-goreng', 18000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 1, 'cash');

        // Dapur tidak boleh memproses pesanan yang masih waiting_payment
        $this->actingAs($dapur)
            ->patchJson(route('orders.status.update', $order), ['status' => 'processing'])
            ->assertUnprocessable();

        // Tidak boleh mem-bypass pembayaran lewat update status confirmed
        $this->actingAs($kasir)
            ->patchJson(route('orders.status.update', $order), ['status' => 'confirmed'])
            ->assertUnprocessable();

        // Lunasi lewat endpoint resmi kasir
        $this->actingAs($kasir)
            ->postJson(route('orders.pay.cash.confirm', $order))
            ->assertOk();

        // Kasir tidak berwenang mengubah confirmed -> processing (hak dapur/admin)
        $this->actingAs($kasir)
            ->patchJson(route('orders.status.update', $order), ['status' => 'processing'])
            ->assertForbidden();

        // Pembeli ditolak mengubah status
        $this->actingAs($pembeli)
            ->patchJson(route('orders.status.update', $order), ['status' => 'processing'])
            ->assertForbidden();

        // Dapur tidak boleh melompat langsung confirmed -> completed
        $this->actingAs($dapur)
            ->patchJson(route('orders.status.update', $order), ['status' => 'completed'])
            ->assertUnprocessable();
    }

    public function test_pembatalan_pesanan_waiting_payment_mengembalikan_stok_dan_menggagalkan_payment(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_cancel');
        $product = $this->createProduct('Ayam Bakar', 'ayam-bakar', 27000, 10);

        $order = $this->checkoutOrder($pembeli, $product, 3, 'qris');
        $this->assertSame(7, $product->fresh()->stock);

        $this->actingAs($pembeli)
            ->postJson(route('orders.cancel', $order), [
                'notes' => 'Salah pilih menu.',
            ])
            ->assertOk()
            ->assertJsonPath('order.order_status', 'cancelled');

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame('failed', Payment::where('order_id', $order->id)->firstOrFail()->payment_status);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $pembeli->id,
            'previous_status' => 'waiting_payment',
            'new_status' => 'cancelled',
        ]);
    }

    public function test_pembeli_terlindungi_anti_idor_pada_daftar_detail_dan_pembatalan(): void
    {
        $pembeliA = $this->createUser($this->pembeliRole, 'pembeli_idor_a');
        $pembeliB = $this->createUser($this->pembeliRole, 'pembeli_idor_b');
        $product = $this->createProduct('Bakso Urat', 'bakso-urat', 20000, 10);

        $orderA = $this->checkoutOrder($pembeliA, $product, 1, 'cash');
        $orderB = $this->checkoutOrder($pembeliB, $product, 1, 'cash');

        // Daftar pesanan Pembeli A hanya memuat order milik A
        $this->actingAs($pembeliA)
            ->getJson(route('orders.index'))
            ->assertOk()
            ->assertJsonCount(1, 'orders.data')
            ->assertJsonPath('orders.data.0.id', $orderA->id);

        // Pembeli A tidak boleh melihat detail atau membatalkan order milik Pembeli B
        $this->actingAs($pembeliA)
            ->getJson(route('orders.show', $orderB))
            ->assertForbidden();

        $this->actingAs($pembeliA)
            ->postJson(route('orders.cancel', $orderB))
            ->assertForbidden();
    }

    public function test_daftar_pembayaran_tunai_menunggu_konfirmasi_khusus_kasir_dan_admin(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_cash_list');
        $kasir = $this->createUser($this->kasirRole, 'kasir_cash_list');
        $dapur = $this->createUser($this->dapurRole, 'dapur_cash_list');
        $product = $this->createProduct('Soto Ayam', 'soto-ayam', 22000, 10);

        $cashOrder = $this->checkoutOrder($pembeli, $product, 1, 'cash');
        $this->checkoutOrder($pembeli, $product, 1, 'qris');

        // Pembeli & dapur tidak boleh akses endpoint kasir
        $this->actingAs($pembeli)->getJson(route('orders.cash.pending'))->assertForbidden();
        $this->actingAs($dapur)->getJson(route('orders.cash.pending'))->assertForbidden();

        // Kasir hanya melihat order cash yang pending (bukan QRIS)
        $this->actingAs($kasir)
            ->getJson(route('orders.cash.pending'))
            ->assertOk()
            ->assertJsonCount(1, 'orders.data')
            ->assertJsonPath('orders.data.0.id', $cashOrder->id);
    }

    public function test_search_filter_dan_pagination_pesanan_bekerja_di_database(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_filter');
        $kasir = $this->createUser($this->kasirRole, 'kasir_filter');
        $admin = $this->createUser($this->adminRole, 'admin_filter');
        $product = $this->createProduct('Es Teh Manis', 'es-teh-manis', 6000, 50);

        $order1 = $this->checkoutOrder($pembeli, $product, 1, 'cash');
        $order2 = $this->checkoutOrder($pembeli, $product, 1, 'qris');
        $order3 = $this->checkoutOrder($pembeli, $product, 1, 'cash');

        // Lunasi order1 agar statusnya confirmed + paid
        $this->actingAs($kasir)
            ->postJson(route('orders.pay.cash.confirm', $order1))
            ->assertOk();

        // Search berdasarkan nomor order
        $this->actingAs($admin)
            ->getJson(route('orders.index', ['search' => $order2->order_number]))
            ->assertOk()
            ->assertJsonCount(1, 'orders.data')
            ->assertJsonPath('orders.data.0.id', $order2->id);

        // Filter payment_status = paid & order_status = confirmed
        $this->actingAs($admin)
            ->getJson(route('orders.index', [
                'order_status' => 'confirmed',
                'payment_status' => 'paid',
            ]))
            ->assertOk()
            ->assertJsonCount(1, 'orders.data')
            ->assertJsonPath('orders.data.0.id', $order1->id);

        // Filter payment_method = qris
        $this->actingAs($admin)
            ->getJson(route('orders.index', ['payment_method' => 'qris']))
            ->assertOk()
            ->assertJsonCount(1, 'orders.data')
            ->assertJsonPath('orders.data.0.id', $order2->id);

        // Pagination per_page = 2 -> total 3, halaman 1 berisi 2 data
        $this->actingAs($admin)
            ->getJson(route('orders.index', ['per_page' => 2]))
            ->assertOk()
            ->assertJsonCount(2, 'orders.data')
            ->assertJsonPath('orders.total', 3)
            ->assertJsonPath('orders.last_page', 2);

        $this->assertNotNull($order3);
    }
}