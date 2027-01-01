<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DashboardService
{
    /**
     * Data Dashboard Kasir:
     * transaksi hari ini, pembayaran tunai menunggu konfirmasi, pembayaran berhasil, dan riwayat pembayaran.
     *
     * @return array<string, mixed>
     */
    public function getCashierDashboard(): array
    {
        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $todayOrdersCount = Order::whereBetween('created_at', [$startOfDay, $endOfDay])->count();

        $todayPaidPaymentsQuery = Payment::where('payment_status', 'paid')
            ->whereBetween('paid_at', [$startOfDay, $endOfDay]);

        $todayPaidPaymentsCount = (clone $todayPaidPaymentsQuery)->count();
        $todayPaidRevenue = round((float) (clone $todayPaidPaymentsQuery)->sum('amount'), 2);

        $pendingCashQuery = Payment::where('payment_method', 'cash')
            ->where('payment_status', 'pending')
            ->whereHas('order', fn (Builder $q) => $q->where('order_status', 'waiting_payment'));

        $pendingCashCount = (clone $pendingCashQuery)->count();
        $pendingCashAmount = round((float) (clone $pendingCashQuery)->sum('amount'), 2);

        $paidPaymentsQuery = Payment::where('payment_status', 'paid');
        $totalPaidPaymentsCount = (clone $paidPaymentsQuery)->count();
        $totalPaidRevenue = round((float) (clone $paidPaymentsQuery)->sum('amount'), 2);

        $pendingCashPayments = Order::query()
            ->with([
                'user:id,name,username,phone',
                'items',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->where('order_status', 'waiting_payment')
            ->whereHas('payments', function (Builder $q) {
                $q->where('payment_method', 'cash')
                    ->where('payment_status', 'pending');
            })
            ->oldest('created_at')
            ->limit(10)
            ->get();

        $paymentHistory = Payment::query()
            ->with([
                'order:id,order_number,user_id,order_status,total_amount,created_at',
                'order.user:id,name,username,phone',
            ])
            ->latest('id')
            ->limit(15)
            ->get();

        return [
            'summary' => [
                'today_transactions_count' => $todayOrdersCount,
                'today_paid_payments_count' => $todayPaidPaymentsCount,
                'today_paid_revenue' => $todayPaidRevenue,
                'pending_cash_count' => $pendingCashCount,
                'pending_cash_amount' => $pendingCashAmount,
                'paid_payments_count' => $totalPaidPaymentsCount,
                'paid_payments_total' => $totalPaidRevenue,
            ],
            'pending_cash_payments' => $pendingCashPayments,
            'payment_history' => $paymentHistory,
        ];
    }

    /**
     * Data Dashboard Petugas Dapur:
     * pesanan menunggu diproses (confirmed), sedang diproses (processing), dan siap diambil (ready).
     * Hanya pesanan yang pembayarannya sudah paid.
     *
     * @return array<string, mixed>
     */
    public function getKitchenDashboard(): array
    {
        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $paidActiveBase = fn (string $status) => Order::query()
            ->where('order_status', $status)
            ->whereHas('payments', fn (Builder $q) => $q->where('payment_status', 'paid'));

        $confirmedCount = $paidActiveBase('confirmed')->count();
        $processingCount = $paidActiveBase('processing')->count();
        $readyCount = $paidActiveBase('ready')->count();

        $completedTodayCount = Order::query()
            ->where('order_status', 'completed')
            ->whereBetween('completed_at', [$startOfDay, $endOfDay])
            ->count();

        $loadQueue = fn (string $status) => $paidActiveBase($status)
            ->with([
                'user:id,name,username,phone',
                'items',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->oldest('created_at')
            ->limit(20)
            ->get();

        return [
            'summary' => [
                'confirmed_count' => $confirmedCount,
                'processing_count' => $processingCount,
                'ready_count' => $readyCount,
                'total_active_queue_count' => $confirmedCount + $processingCount + $readyCount,
                'completed_today_count' => $completedTodayCount,
            ],
            'queues' => [
                'confirmed' => $loadQueue('confirmed'),
                'processing' => $loadQueue('processing'),
                'ready' => $loadQueue('ready'),
            ],
        ];
    }

    /**
     * Data Dashboard Pembeli:
     * jumlah pesanan, pesanan aktif, dan riwayat transaksi milik pembeli sendiri.
     *
     * @return array<string, mixed>
     */
    public function getCustomerDashboard(User $customer): array
    {
        $activeStatuses = ['waiting_payment', 'confirmed', 'processing', 'ready'];

        $totalOrdersCount = Order::where('user_id', $customer->id)->count();

        $activeOrdersCount = Order::where('user_id', $customer->id)
            ->whereIn('order_status', $activeStatuses)
            ->count();

        $completedOrdersCount = Order::where('user_id', $customer->id)
            ->where('order_status', 'completed')
            ->count();

        $cancelledOrdersCount = Order::where('user_id', $customer->id)
            ->where('order_status', 'cancelled')
            ->count();

        $totalSpent = round((float) Order::where('user_id', $customer->id)
            ->whereHas('payments', fn (Builder $q) => $q->where('payment_status', 'paid'))
            ->sum('total_amount'), 2);

        $activeOrders = Order::query()
            ->with([
                'items',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->where('user_id', $customer->id)
            ->whereIn('order_status', $activeStatuses)
            ->latest('created_at')
            ->limit(10)
            ->get();

        $recentOrders = Order::query()
            ->with([
                'items',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->where('user_id', $customer->id)
            ->latest('created_at')
            ->limit(15)
            ->get();

        return [
            'summary' => [
                'total_orders_count' => $totalOrdersCount,
                'active_orders_count' => $activeOrdersCount,
                'completed_orders_count' => $completedOrdersCount,
                'cancelled_orders_count' => $cancelledOrdersCount,
                'total_spent' => $totalSpent,
            ],
            'active_orders' => $activeOrders,
            'order_history' => $recentOrders,
        ];
    }
}