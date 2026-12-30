<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class DashboardTest extends TestCase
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
        Notification::fake();

        $this->adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $this->kasirRole = Role::create(['name' => 'Kasir', 'slug' => 'kasir']);
        $this->dapurRole = Role::create(['name' => 'Petugas Dapur', 'slug' => 'dapur']);
        $this->pembeliRole = Role::create(['name' => 'Pembeli', 'slug' => 'pembeli']);

        $this->category = Category::create([
            'name' => 'Makanan & Minuman',
            'slug' => 'makanan-minuman',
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

        $product->forceFill(['stock' => $stock])->save();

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

    public function test_dashboard_kasir_menghitung_metrik_asli_database_dan_membatasi_role(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_dash_kasir');
        $kasir = $this->createUser($this->kasirRole, 'kasir_dash');
        $dapur = $this->createUser($this->dapurRole, 'dapur_dash_block');
        $product = $this->createProduct('Nasi Rames', 'nasi-rames', 20000, 20);

        // Order 1: Cash lunas hari ini (20.000)
        $orderPaid = $this->checkoutOrder($pembeli, $product, 1, 'cash');
        $this->actingAs($kasir)
            ->postJson(route('orders.pay.cash.confirm', $orderPaid))
            ->assertOk();

        // Order 2: Cash masih menunggu konfirmasi (40.000)
        $orderCashPending = $this->checkoutOrder($pembeli, $product, 2, 'cash');

        // Order 3: QRIS pending (tidak masuk pending cash)
        $this->checkoutOrder($pembeli, $product, 1, 'qris');

        // Role lain ditolak 403
        $this->actingAs($pembeli)->getJson(route('kasir.dashboard'))->assertForbidden();
        $this->actingAs($dapur)->getJson(route('kasir.dashboard'))->assertForbidden();

        // Kasir melihat metrik akurat dari DB
        $this->actingAs($kasir)
            ->getJson(route('kasir.dashboard'))
            ->assertOk()
            ->assertJsonPath('dashboard.summary.today_transactions_count', 3)
            ->assertJsonPath('dashboard.summary.today_paid_payments_count', 1)
            ->assertJsonPath('dashboard.summary.today_paid_revenue', 20000)
            ->assertJsonPath('dashboard.summary.pending_cash_count', 1)
            ->assertJsonPath('dashboard.summary.pending_cash_amount', 40000)
            ->assertJsonPath('dashboard.summary.paid_payments_count', 1)
            ->assertJsonPath('dashboard.summary.paid_payments_total', 20000)
            ->assertJsonCount(1, 'dashboard.pending_cash_payments')
            ->assertJsonPath('dashboard.pending_cash_payments.0.id', $orderCashPending->id)
            ->assertJsonCount(3, 'dashboard.payment_history');
    }

    public function test_dashboard_dapur_mengelompokkan_antrean_berbayar_dan_membatasi_role(): void
    {
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_dash_dapur');
        $kasir = $this->createUser($this->kasirRole, 'kasir_dash_dapur');
        $dapur = $this->createUser($this->dapurRole, 'dapur_dash');
        $product = $this->createProduct('Sate Ayam', 'sate-ayam', 25000, 20);

        // 1. Order belum bayar (tidak boleh masuk antrean dapur)
        $this->checkoutOrder($pembeli, $product, 1, 'cash');

        // 2. Order confirmed (menunggu diproses)
        $orderConfirmed = $this->checkoutOrder($pembeli, $product, 1, 'cash');
        $this->actingAs($kasir)->postJson(route('orders.pay.cash.confirm', $orderConfirmed))->assertOk();

        // 3. Order processing (sedang diproses)
        $orderProcessing = $this->checkoutOrder($pembeli, $product, 1, 'cash');
        $this->actingAs($kasir)->postJson(route('orders.pay.cash.confirm', $orderProcessing))->assertOk();
        $this->actingAs($dapur)->patchJson(route('orders.status.update', $orderProcessing), ['status' => 'processing'])->assertOk();

        // 4. Order ready (siap diambil)
        $orderReady = $this->checkoutOrder($pembeli, $product, 1, 'cash');
        $this->actingAs($kasir)->postJson(route('orders.pay.cash.confirm', $orderReady))->assertOk();
        $this->actingAs($dapur)->patchJson(route('orders.status.update', $orderReady), ['status' => 'processing'])->assertOk();
        $this->actingAs($dapur)->patchJson(route('orders.status.update', $orderReady), ['status' => 'ready'])->assertOk();

        // 5. Order completed hari ini
        $orderCompleted = $this->checkoutOrder($pembeli, $product, 1, 'cash');
        $this->actingAs($kasir)->postJson(route('orders.pay.cash.confirm', $orderCompleted))->assertOk();
        $this->actingAs($dapur)->patchJson(route('orders.status.update', $orderCompleted), ['status' => 'processing'])->assertOk();
        $this->actingAs($dapur)->patchJson(route('orders.status.update', $orderCompleted), ['status' => 'ready'])->assertOk();
        $this->actingAs($kasir)->patchJson(route('orders.status.update', $orderCompleted), ['status' => 'completed'])->assertOk();

        // Role lain ditolak 403
        $this->actingAs($pembeli)->getJson(route('dapur.dashboard'))->assertForbidden();
        $this->actingAs($kasir)->getJson(route('dapur.dashboard'))->assertForbidden();

        // Dapur melihat 1 confirmed, 1 processing, 1 ready, 3 aktif, 1 selesai hari ini
        $this->actingAs($dapur)
            ->getJson(route('dapur.dashboard'))
            ->assertOk()
            ->assertJsonPath('dashboard.summary.confirmed_count', 1)
            ->assertJsonPath('dashboard.summary.processing_count', 1)
            ->assertJsonPath('dashboard.summary.ready_count', 1)
            ->assertJsonPath('dashboard.summary.total_active_queue_count', 3)
            ->assertJsonPath('dashboard.summary.completed_today_count', 1)
            ->assertJsonPath('dashboard.queues.confirmed.0.id', $orderConfirmed->id)
            ->assertJsonPath('dashboard.queues.processing.0.id', $orderProcessing->id)
            ->assertJsonPath('dashboard.queues.ready.0.id', $orderReady->id);
    }

    public function test_dashboard_pembeli_terisolasi_anti_idor_dan_menghitung_pesanan_aktif(): void
    {
        $pembeliA = $this->createUser($this->pembeliRole, 'pembeli_dash_a');
        $pembeliB = $this->createUser($this->pembeliRole, 'pembeli_dash_b');
        $kasir = $this->createUser($this->kasirRole, 'kasir_dash_cust');
        $dapur = $this->createUser($this->dapurRole, 'dapur_dash_cust');
        $product = $this->createProduct('Bakmi Jawa', 'bakmi-jawa', 18000, 20);

        // Pembeli A: 1 aktif (waiting_payment), 1 selesai (paid 18.000), 1 batal
        $activeOrderA = $this->checkoutOrder($pembeliA, $product, 1, 'cash');

        $completedOrderA = $this->checkoutOrder($pembeliA, $product, 1, 'cash');
        $this->actingAs($kasir)->postJson(route('orders.pay.cash.confirm', $completedOrderA))->assertOk();
        $this->actingAs($dapur)->patchJson(route('orders.status.update', $completedOrderA), ['status' => 'processing'])->assertOk();
        $this->actingAs($dapur)->patchJson(route('orders.status.update', $completedOrderA), ['status' => 'ready'])->assertOk();
        $this->actingAs($kasir)->patchJson(route('orders.status.update', $completedOrderA), ['status' => 'completed'])->assertOk();

        $cancelledOrderA = $this->checkoutOrder($pembeliA, $product, 1, 'cash');
        $this->actingAs($pembeliA)->postJson(route('orders.cancel', $cancelledOrderA))->assertOk();

        // Pembeli B: 1 order (tidak boleh ikut terhitung di dashboard Pembeli A)
        $this->checkoutOrder($pembeliB, $product, 2, 'cash');

        // Role lain ditolak 403
        $this->actingAs($kasir)->getJson(route('pembeli.dashboard'))->assertForbidden();
        $this->actingAs($dapur)->getJson(route('pembeli.dashboard'))->assertForbidden();

        // Dashboard Pembeli A akurat & hanya memuat pesanan miliknya
        $this->actingAs($pembeliA)
            ->getJson(route('pembeli.dashboard'))
            ->assertOk()
            ->assertJsonPath('dashboard.summary.total_orders_count', 3)
            ->assertJsonPath('dashboard.summary.active_orders_count', 1)
            ->assertJsonPath('dashboard.summary.completed_orders_count', 1)
            ->assertJsonPath('dashboard.summary.cancelled_orders_count', 1)
            ->assertJsonPath('dashboard.summary.total_spent', 18000)
            ->assertJsonCount(1, 'dashboard.active_orders')
            ->assertJsonPath('dashboard.active_orders.0.id', $activeOrderA->id)
            ->assertJsonCount(3, 'dashboard.order_history');
    }

    public function test_dashboard_role_tetap_merender_view_blade_untuk_request_browser(): void
    {
        $kasir = $this->createUser($this->kasirRole, 'kasir_html');
        $dapur = $this->createUser($this->dapurRole, 'dapur_html');
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_html');

        $this->actingAs($kasir)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('roleLabel', 'Kasir')
            ->assertViewHas('dashboardData');

        $this->actingAs($dapur)
            ->get(route('dapur.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('roleLabel', 'Dapur')
            ->assertViewHas('dashboardData');

        $this->actingAs($pembeli)
            ->get(route('pembeli.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('roleLabel', 'Pembeli')
            ->assertViewHas('dashboardData');
    }

    public function test_dashboard_admin_terhubung_ke_controller_menghitung_metrik_dan_membatasi_role(): void
    {
        $admin = $this->createUser($this->adminRole, 'admin_dash');
        $kasir = $this->createUser($this->kasirRole, 'kasir_dash_admin_block');
        $pembeli = $this->createUser($this->pembeliRole, 'pembeli_dash_admin');

        $productLowStock = $this->createProduct('Es Teh Manis', 'es-teh-manis', 8000, 4);
        $productNormal = $this->createProduct('Nasi Goreng', 'nasi-goreng', 22000, 15);

        $order = $this->checkoutOrder($pembeli, $productNormal, 1, 'cash');
        $this->actingAs($kasir)
            ->postJson(route('orders.pay.cash.confirm', $order))
            ->assertOk();

        // Non-admin ditolak 403
        $this->actingAs($kasir)->getJson(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pembeli)->getJson(route('admin.dashboard'))->assertForbidden();

        // Admin JSON mengembalikan stats master data + transaksi
        $this->actingAs($admin)
            ->getJson(route('admin.dashboard'))
            ->assertOk()
            ->assertJsonPath('dashboard.stats.categories_count', 1)
            ->assertJsonPath('dashboard.stats.products_count', 2)
            ->assertJsonPath('dashboard.stats.low_stock_products_count', 1)
            ->assertJsonPath('dashboard.stats.users_count', 3)
            ->assertJsonPath('dashboard.stats.orders_count', 1)
            ->assertJsonPath('dashboard.stats.today_paid_revenue', 22000)
            ->assertJsonPath('dashboard.low_stock_products.0.id', $productLowStock->id)
            ->assertJsonPath('dashboard.recent_orders.0.id', $order->id);

        // Request browser tetap 200 OK (fallback aman sebelum view admin.dashboard tersedia)
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('stats')
            ->assertViewHas('recentOrders')
            ->assertViewHas('lowStockProducts');
    }
}