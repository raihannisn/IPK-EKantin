<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $startOfDay = now()->startOfDay();$endOfDay = now()->endOfDay();
        $search = trim((string)$request->input('q', ''));

        $stats = [
            'categories_count' => Category::query()->count(),
            'products_count' => Product::query()->count(),
            'low_stock_products_count' => Product::query()->where('stock', '<=', 5)->count(),
            'active_promotions_count' => Promotion::query()->where('is_active', true)->count(),
            'users_count' => User::query()->count(),
            'active_users_count' => User::query()->where('is_active', true)->count(),
            'orders_count' => Order::query()->count(),
            'today_orders_count' => Order::query()->whereBetween('created_at', [$startOfDay,$endOfDay])->count(),
            'today_paid_revenue' => round((float) Payment::query()
                ->where('payment_status', 'paid')
                ->whereBetween('paid_at', [$startOfDay,$endOfDay])
                ->sum('amount'), 2),
        ];

        $recentOrdersQuery = Order::query()
            ->with([
                'user:id,name,username',
                'payments' => fn ($q) =>$q->latest('id'),
            ])
            ->latest('id');

        if ($search !== '') {$recentOrdersQuery->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "\%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "\%{$search}%"));
            });
        }

        $recentOrders =$recentOrdersQuery->limit(8)->get();

        $lowStockProducts = Product::query()
            ->with('category:id,name,slug')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data dashboard admin berhasil diambil.',
                'dashboard' => [
                    'stats' => $stats,
                    'recent_orders' => $recentOrders,
                    'low_stock_products' => $lowStockProducts,
                ],
            ]);
        }

        $cashPendingCount = Order::query()
            ->where('order_status', 'waiting_payment')
            ->whereHas('payments', fn ($q) =>$q->where('payment_method', 'cash')->where('payment_status', 'pending'))
            ->count();

        $preparingCount = Order::query()
            ->whereIn('order_status', ['confirmed', 'processing'])
            ->count();

        $paidAll = Payment::query()->where('payment_status', 'paid')->get(['payment_method', 'amount', 'paid_at']);
        $paidTotalCount =$paidAll->count();

        $paymentBreakdown = collect(['qris' => 'QRIS', 'cash' => 'Tunai'])
            ->map(function (string $label, string $key) use ($paidAll, $paidTotalCount): array {$count = $paidAll->where('payment_method',$key)->count();

                return [
                    'method_label' => $label,
                    'percentage' => $paidTotalCount > 0 ? (int) round(($count / $paidTotalCount) * 100) : 0,
                ];
            })
            ->values();

        // Grafik penjualan 7 hari terakhir (kompatibel MySQL & SQLite)
        $chartLabels = [];$chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $dayStart =$day->copy()->startOfDay();
            $dayEnd =$day->copy()->endOfDay();

            $chartLabels[] =$day->translatedFormat('d M');
            $chartValues[] = (float)$paidAll
                ->filter(fn (Payment $p) => $p->paid_at &&$p->paid_at->between($dayStart,$dayEnd))
                ->sum('amount');
        }

        $latestOrders = $recentOrders->map(function (Order$order): array {
            $payment =$order->payments->first();

            return [
                'id' => $order->id,
                'code' => $order->order_number,
                'customer' => ['name' => $order->user?->name ?? 'Pembeli'],
                'created_at_formatted' => $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H.i') ?? '-',
                'payment_method_label' => match ($payment?->payment_method) {
                    'qris' => 'QRIS',
                    'cash' => 'Tunai',
                    default => '-',
                },
                'total_formatted' => 'Rp' . number_format((float) $order->total_amount, 0, ',', '.'), 'status_label' => AdminWorkspaceController::orderStatusLabel($order->order_status),
                'pill_class' => AdminWorkspaceController::orderPillClass($order->order_status),
            ];
        });

        $lowStockItems = $lowStockProducts->map(fn (Product$product): array => [
            'id' => $product->id,
            'name' => $product->name,
            'category_name' => $product->category?->name ?? 'Umum',
            'stock' => (int) $product->stock,
            'stock_label' => (int) $product->stock <= 0 ? 'Stok Habis' : "Sisa {$product->stock}",
        ]);

        $viewName = view()->exists('admin.dashboard') ? 'admin.dashboard' : 'dashboard';

        return view($viewName, [
            'roleLabel' => 'Admin',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'summary' => [
                'active_users' => $stats['active_users_count'],
                'orders_count' => $stats['today_orders_count'],
                'active_canteens' => $stats['categories_count'],
                'sales_formatted' => 'Rp' . number_format($stats['today_paid_revenue'], 0, ',', '.'), 'cash_pending' =>$cashPendingCount,
                'preparing' => $preparingCount,
            ],
            'latestOrders' => $latestOrders,
            'lowStockItems' => $lowStockItems,
            'paymentBreakdown' => $paymentBreakdown,
            'salesChart' => [
                'labels' => $chartLabels,
                'values' => $chartValues,
            ],
        ]);
    }
}