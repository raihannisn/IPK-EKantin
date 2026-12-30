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
        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $stats = [
            'categories_count' => Category::query()->count(),
            'products_count' => Product::query()->count(),
            'low_stock_products_count' => Product::query()->where('stock', '<=', 5)->count(),
            'active_promotions_count' => Promotion::query()->where('is_active', true)->count(),
            'users_count' => User::query()->count(),
            'active_users_count' => User::query()->where('is_active', true)->count(),
            'orders_count' => Order::query()->count(),
            'today_orders_count' => Order::query()->whereBetween('created_at', [$startOfDay, $endOfDay])->count(),
            'today_paid_revenue' => round((float) Payment::query()
                ->where('payment_status', 'paid')
                ->whereBetween('paid_at', [$startOfDay, $endOfDay])
                ->sum('amount'), 2),
        ];

        $recentOrders = Order::query()
            ->with([
                'user:id,name,username',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->latest('id')
            ->limit(5)
            ->get();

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

        $viewName = view()->exists('admin.dashboard') ? 'admin.dashboard' : 'dashboard';

        return view($viewName, [
            'roleLabel' => 'Admin',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}