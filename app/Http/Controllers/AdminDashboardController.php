<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'categories_count' => Category::query()->count(),
            'products_count' => Product::query()->count(),
            'low_stock_products_count' => Product::query()->where('stock', '<=', 5)->count(),
            'active_promotions_count' => Promotion::query()->where('is_active', true)->count(),
            'users_count' => User::query()->count(),
            'active_users_count' => User::query()->where('is_active', true)->count(),
        ];

        $recentOrders = class_exists(Order::class)
            ? Order::query()->latest()->limit(5)->get()
            : collect();

        $lowStockProducts = Product::query()
            ->with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }
}