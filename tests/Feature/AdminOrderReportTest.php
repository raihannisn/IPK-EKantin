<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $buyerRole = Role::create(['name' => 'Pembeli', 'slug' => 'pembeli']);
        $this->admin = $this->createUser($adminRole, 'admin_report');
        $this->buyer = $this->createUser($buyerRole, 'buyer_report');
    }

    public function test_admin_history_filters_orders_and_shows_buyer_and_payment_data(): void
    {
        $matchingOrder = $this->createOrder('IPK-REPORT-MATCH', 'waiting_payment', 'qris', 'pending');
        $this->createOrder('IPK-REPORT-OTHER', 'confirmed', 'cash', 'paid', now()->subDay()->toDateTimeString());

        $this->actingAs($this->admin)
            ->get(route('admin.history', [
                'q' => 'IPK-REPORT-MATCH',
                'date_from' => now()->toDateString(),
                'date_to' => now()->toDateString(),
                'order_status' => 'waiting_payment',
                'payment_status' => 'pending',
                'payment_method' => 'qris',
            ]))
            ->assertOk()
            ->assertSee('Laporan Transaksi')
            ->assertSee('IPK-REPORT-MATCH')
            ->assertSee('buyer_report')
            ->assertSee('QRIS')
            ->assertSee('Menunggu pembayaran')
            ->assertDontSee('IPK-REPORT-OTHER')
            ->assertViewHas('orders', fn ($orders): bool => $orders->total() === 1
                && $orders->perPage() === 20
                && $orders->first()->id === $matchingOrder->id);
    }

    public function test_csv_export_uses_active_filters_and_includes_required_report_fields(): void
    {
        $matchingOrder = $this->createOrder('IPK-REPORT-CASH', 'confirmed', 'cash', 'paid');
        $this->createOrder('IPK-REPORT-QRIS', 'waiting_payment', 'qris', 'pending');

        $response = $this->actingAs($this->admin)
            ->get(route('admin.history.export', [
                'order_status' => 'confirmed',
                'payment_method' => 'cash',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();

        $this->assertStringContainsString('order_number,buyer_name,total_amount,payment_method,payment_status,order_status,created_at', $csv);
        $this->assertStringContainsString($matchingOrder->order_number, $csv);
        $this->assertStringContainsString('buyer_report', $csv);
        $this->assertStringContainsString('cash,paid,confirmed', $csv);
        $this->assertStringNotContainsString('IPK-REPORT-QRIS', $csv);
    }

    private function createUser(Role $role, string $username): User
    {
        return User::create([
            'role_id' => $role->id,
            'name' => $username,
            'username' => $username,
            'email' => "{$username}@example.com",
            'password' => 'password123',
            'is_active' => true,
        ]);
    }

    private function createOrder(
        string $orderNumber,
        string $orderStatus,
        string $paymentMethod,
        string $paymentStatus,
        ?string $createdAt = null
    ): Order {
        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $this->buyer->id,
            'subtotal' => 10000,
            'discount_amount' => 0,
            'total_amount' => 10000,
            'order_status' => $orderStatus,
        ]);

        if ($createdAt !== null) {
            $order->created_at = $createdAt;
            $order->save();
        }

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $paymentMethod,
            'amount' => 10000,
            'payment_status' => $paymentStatus,
        ]);

        return $order;
    }
}
