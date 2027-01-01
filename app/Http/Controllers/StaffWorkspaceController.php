<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Services\DashboardService;
use App\Services\OrderService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class StaffWorkspaceController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
        private readonly OrderService $orderService,
    ) {}

    public function cashierDashboard(): View
    {
        $data = $this->dashboardService->getCashierDashboard();

        return view('cashier.dashboard', self::buildCashierDashboardViewData($data));
    }

    public function cashierOrders(Request $request): View
    {
        $filters = [
            'search' => $request->input('q', $request->input('search')),
            'per_page' => 15,
        ];

        $status = $request->input('status');
        if ($status === 'pending') {
            $filters['order_status'] = 'waiting_payment';
        } elseif ($status === 'paid') {
            $filters['payment_status'] = 'paid';
        } elseif (in_array($status, ['confirmed', 'processing', 'ready', 'completed', 'cancelled'], true)) {
            $filters['order_status'] = $status;
        }

        $orders = $this->orderService->listOrders($request->user(), $filters);
        $orders->through(fn (Order $order): array => self::mapOrderRow($order));

        return view('cashier.pesanan', [
            'orders' => $orders,
            'canteenName' => 'Kantin Info Perut Kenyang',
        ]);
    }

    public function cashierOrderDetail(Request $request, Order $order): View
    {
        $detail = $this->orderService->getOrderDetail($request->user(), $order);
        $allowedNext = $this->orderService->allowedNextStatusesFor($request->user(), $detail);

        return view('cashier.detail', [
            'orderModel' => $detail,
            'order' => self::mapOrderDetail($detail),
            'allowedNextStatuses' => $allowedNext,
            'canteenName' => 'Kantin Info Perut Kenyang',
        ]);
    }

    public function cashierOrderReceipt(Order $order): RedirectResponse
    {
        return redirect()->route('orders.show', ['order' => $order, 'view' => 'struk']);
    }

    public function cashierHistory(Request $request): View
    {
        $orders = $this->orderService->listOrders($request->user(), [
            'search' => $request->input('q', $request->input('search')),
            'per_page' => 15,
        ]);

        $orders->through(fn (Order $order): array => self::mapOrderRow($order));

        return view('cashier.riwayat', [
            'orders' => $orders,
            'canteenName' => 'Kantin Info Perut Kenyang',
        ]);
    }

    public function kitchenQueue(): View
    {
        $data = $this->dashboardService->getKitchenDashboard();

        return view('kitchen.antrean', self::buildKitchenQueueViewData($data));
    }

    public function kitchenDetail(Request $request, ?Order $order = null): View
    {
        if (! $order && $request->filled('order')) {
            $order = Order::find($request->integer('order'));
        }

        if (! $order) {
            $order = Order::query()
                ->whereIn('order_status', ['confirmed', 'processing', 'ready'])
                ->whereHas('payments', fn (Builder $q) => $q->where('payment_status', 'paid'))
                ->oldest('created_at')
                ->first();
        }

        $mappedOrder = null;
        $allowedNext = [];

        if ($order) {
            $detail = $this->orderService->getOrderDetail($request->user(), $order);
            $mappedOrder = self::mapOrderDetail($detail);
            $allowedNext = $this->orderService->allowedNextStatusesFor($request->user(), $detail);
            $order = $detail;
        }

        return view('kitchen.detail', [
            'orderModel' => $order,
            'order' => $mappedOrder,
            'allowedNextStatuses' => $allowedNext,
        ]);
    }

    public function kitchenHistory(Request $request): View
    {
        $method = $request->input('method');
        $categoryId = $request->integer('category_id') ?: null;

        $query = Order::query()
            ->with([
                'user:id,name,username',
                'items.product:id,name,category_id',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->where('order_status', 'completed')
            ->latest('completed_at')
            ->latest('id');

        if (in_array($method, ['qris', 'cash'], true)) {
            $query->whereHas('payments', fn (Builder $q) => $q->where('payment_method', $method));
        }

        if ($categoryId) {
            $query->whereHas('items.product', fn (Builder $q) => $q->where('category_id', $categoryId));
        }

        $orders = $query->paginate(15)->withQueryString();
        $orders->through(fn (Order $order): array => self::mapKitchenHistoryRow($order));

        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $todayCompleted = Order::query()
            ->with(['payments' => fn ($q) => $q->latest('id')])
            ->where('order_status', 'completed')
            ->whereBetween('completed_at', [$startOfDay, $endOfDay])
            ->get();

        $durations = $todayCompleted
            ->map(function (Order $item): ?int {
                if (! $item->created_at || ! $item->completed_at) {
                    return null;
                }

                return max(1, (int) $item->created_at->diffInMinutes($item->completed_at));
            })
            ->filter()
            ->values();

        $avgDuration = $durations->isNotEmpty() ? round($durations->avg()) . ' mnt' : '-';
        $fastestDuration = $durations->isNotEmpty() ? $durations->min() . ' mnt' : '-';

        $paidToday = Payment::query()
            ->where('payment_status', 'paid')
            ->whereBetween('paid_at', [$startOfDay, $endOfDay])
            ->get();

        $paidCount = $paidToday->count();
        $paymentBreakdown = collect(['qris' => 'QRIS', 'cash' => 'Tunai'])
            ->map(function (string $label, string $key) use ($paidToday, $paidCount): array {
                $count = $paidToday->where('payment_method', $key)->count();

                return [
                    'method_label' => $label,
                    'percentage' => $paidCount > 0 ? (int) round(($count / $paidCount) * 100) : 0,
                ];
            })
            ->values();

        $totalRevenue = self::formatRupiah((float) $paidToday->sum('amount'));

        return view('kitchen.riwayat', [
            'orders' => $orders,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'kitchenSummary' => [
                'completed_count' => $todayCompleted->count(),
                'average_duration' => $avgDuration,
                'fastest_duration' => $fastestDuration,
            ],
            'paymentBreakdown' => $paymentBreakdown,
            'totalRevenue' => $totalRevenue,
        ]);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function buildCashierDashboardViewData(array $data): array
    {
        $summary = $data['summary'] ?? [];
        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $cancelledToday = Order::query()
            ->where('order_status', 'cancelled')
            ->whereBetween('updated_at', [$startOfDay, $endOfDay])
            ->count();

        $pendingOrders = collect($data['pending_cash_payments'] ?? [])
            ->map(fn (Order $order): array => self::mapOrderRow($order));

        $recentActivities = collect($data['payment_history'] ?? [])
            ->map(function (Payment $payment): array {
                $order = $payment->order;
                $time = $payment->paid_at ?? $payment->updated_at ?? $payment->created_at;
                $method = $payment->payment_method === 'qris' ? 'QRIS' : 'Tunai';
                $status = self::paymentStatusLabel($payment->payment_status);

                return [
                    'created_at_formatted' => $time ? Carbon::parse($time)->timezone('Asia/Jakarta')->format('d M, H.i') : '-',
                    'description' => trim(($order?->order_number ?? '#') . ' · ' . ($order?->user?->name ?? 'Pembeli') . " ({$method} · {$status} · " . self::formatRupiah((float) $payment->amount) . ')'),
                ];
            });

        return [
            'canteenName' => 'Kantin Info Perut Kenyang',
            'cashierSummary' => [
                'pending_count' => (int) ($summary['pending_cash_count'] ?? 0),
                'paid_count' => (int) ($summary['today_paid_payments_count'] ?? 0),
                'revenue_formatted' => self::formatRupiah((float) ($summary['today_paid_revenue'] ?? 0)),
                'cancelled_count' => $cancelledToday,
            ],
            'pendingOrders' => $pendingOrders,
            'recentActivities' => $recentActivities,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function buildKitchenQueueViewData(array $data): array
    {
        $summary = $data['summary'] ?? [];
        $queues = $data['queues'] ?? [];

        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $todayCompleted = Order::query()
            ->where('order_status', 'completed')
            ->whereBetween('completed_at', [$startOfDay, $endOfDay])
            ->get(['created_at', 'completed_at']);

        $avgMinutes = $todayCompleted
            ->map(fn (Order $o): ?int => ($o->created_at && $o->completed_at) ? max(1, (int) $o->created_at->diffInMinutes($o->completed_at)) : null)
            ->filter()
            ->avg();

        $mapQueue = fn ($collection): Collection => collect($collection ?? [])->map(fn (Order $order): array => [
            'id' => $order->id,
            'code' => $order->order_number,
            'status' => $order->order_status,
            'customer_name' => $order->user?->name ?? 'Pembeli',
            'items_summary' => $order->items->map(fn ($i) => $i->quantity . 'x ' . ($i->product_name ?? 'Menu'))->implode(', '),
            'notes' => $order->notes,
            'age_label' => $order->created_at?->diffForHumans() ?? '-',
        ]);

        return [
            'kitchenSummary' => [
                'pending_count' => (int) ($summary['confirmed_count'] ?? 0),
                'processing_count' => (int) ($summary['processing_count'] ?? 0),
                'ready_count' => (int) ($summary['ready_count'] ?? 0),
                'completed_today_count' => (int) ($summary['completed_today_count'] ?? 0),
                'average_duration' => $avgMinutes ? 'rata-rata ' . round($avgMinutes) . ' mnt' : 'belum ada selesai hari ini',
            ],
            'ordersByStatus' => [
                'pending' => $mapQueue($queues['confirmed'] ?? []),
                'processing' => $mapQueue($queues['processing'] ?? []),
                'ready' => $mapQueue($queues['ready'] ?? []),
            ],
        ];
    }

    private static function mapOrderRow(Order $order): array
    {
        $payment = $order->payments->first();
        $isPaid = $payment?->payment_status === 'paid';

        return [
            'id' => $order->id,
            'code' => $order->order_number,
            'status' => $order->order_status,
            'status_label' => self::orderStatusLabel($order->order_status),
            'pill_class' => self::orderPillClass($order->order_status),
            'payment_method' => $payment?->payment_method,
            'payment_method_label' => self::paymentMethodLabel($payment?->payment_method),
            'payment_status' => $payment?->payment_status,
            'is_paid' => $isPaid,
            'customer' => [
                'name' => $order->user?->name ?? 'Pembeli',
            ],
            'pending_since' => $order->created_at?->diffForHumans() ?? '-',
            'created_at_formatted' => $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '-',
            'total' => (float) $order->total_amount,
            'total_formatted' => self::formatRupiah((float) $order->total_amount),
        ];
    }

    private static function mapOrderDetail(Order $order): array
    {
        $payment = $order->payments->first();

        return [
            'id' => $order->id,
            'code' => $order->order_number,
            'status' => $order->order_status,
            'status_label' => self::orderStatusLabel($order->order_status),
            'pill_class' => self::orderPillClass($order->order_status),
            'payment_method' => $payment?->payment_method,
            'payment_method_label' => self::paymentMethodLabel($payment?->payment_method),
            'payment_status' => $payment?->payment_status,
            'payment_status_label' => self::paymentStatusLabel($payment?->payment_status),
            'is_paid' => $payment?->payment_status === 'paid',
            'customer' => [
                'name' => $order->user?->name ?? 'Pembeli',
            ],
            'promotion' => [
                'name' => $order->promotion ? "{$order->promotion->name} ({$order->promotion->code})" : 'Tidak digunakan',
            ],
            'created_at_formatted' => $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '-',
            'notes' => $order->notes ?: 'Tidak ada catatan dari pembeli.',
            'subtotal' => (float) $order->subtotal,
            'discount' => (float) $order->discount_amount,
            'total' => (float) $order->total_amount,
            'total_formatted' => self::formatRupiah((float) $order->total_amount),
            'items' => $order->items->map(fn ($item): array => [
                'product' => ['name' => $item->product_name ?? $item->product?->name ?? 'Menu'],
                'quantity' => (int) $item->quantity,
                'subtotal_formatted' => self::formatRupiah((float) ($item->subtotal ?? ((float) $item->unit_price * (int) $item->quantity))),
            ])->values(),
        ];
    }

    private static function mapKitchenHistoryRow(Order $order): array
    {
        $duration = '-';
        if ($order->created_at && $order->completed_at) {
            $duration = max(1, (int) $order->created_at->diffInMinutes($order->completed_at)) . ' mnt';
        }

        return [
            'id' => $order->id,
            'code' => $order->order_number,
            'items_summary' => $order->items->map(fn ($i) => $i->quantity . 'x ' . ($i->product_name ?? 'Menu'))->implode(', '),
            'completed_at_formatted' => ($order->completed_at ?? $order->updated_at)?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '-',
            'preparation_duration' => $duration,
            'status_label' => self::orderStatusLabel($order->order_status),
        ];
    }

    private static function orderStatusLabel(?string $status): string
    {
        return match ($status) {
            'waiting_payment' => 'Menunggu Bayar',
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Sedang Dimasak',
            'ready' => 'Siap Diambil',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => '-',
        };
    }

    private static function orderPillClass(?string $status): string
    {
        return match ($status) {
            'waiting_payment' => 'wait',
            'confirmed', 'processing', 'ready' => 'ok',
            'cancelled' => 'no',
            default => 'done',
        };
    }

    private static function paymentMethodLabel(?string $method): string
    {
        return match ($method) {
            'qris' => 'QRIS',
            'cash' => 'Tunai',
            default => '-',
        };
    }

    private static function paymentStatusLabel(?string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'expired' => 'Kedaluwarsa',
            'failed' => 'Gagal',
            default => '-',
        };
    }

    private static function formatRupiah(float $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}