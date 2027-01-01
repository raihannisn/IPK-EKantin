<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminOrderReportRequest;
use App\Http\Requests\UserRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminWorkspaceController extends Controller
{
    public function analytics(): View
    {
        $paidPayments = Payment::query()->where('payment_status', 'paid')->get(['amount', 'payment_method', 'paid_at']);
        $totalRevenue = (float) $paidPayments->sum('amount');

        $totalOrders = Order::query()->where('order_status', '!=', 'cancelled')->count();
        $averageOrder = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $allPaymentsCount = Payment::query()->count();
        $successRate = $allPaymentsCount > 0
            ? round(($paidPayments->count() / $allPaymentsCount) * 100) . '%'
            : '0%';

        // Tren 7 hari terakhir vs 7 hari sebelumnya
        $labels = [];
        $current = [];
        $previous = [];
        for ($i = 6; $i >= 0; $i--) {
            $curDay = now()->subDays($i);
            $prevDay = now()->subDays($i + 7);

            $labels[] = $curDay->translatedFormat('d M');
            $current[] = (float) $paidPayments
                ->filter(fn (Payment $p) => $p->paid_at && $p->paid_at->between($curDay->copy()->startOfDay(), $curDay->copy()->endOfDay()))
                ->sum('amount');
            $previous[] = (float) $paidPayments
                ->filter(fn (Payment $p) => $p->paid_at && $p->paid_at->between($prevDay->copy()->startOfDay(), $prevDay->copy()->endOfDay()))
                ->sum('amount');
        }

        $paymentStatuses = collect([
            [
                'label' => 'QRIS · Lunas',
                'pill' => 'ok',
                'count' => Payment::query()->where('payment_method', 'qris')->where('payment_status', 'paid')->count(),
            ],
            [
                'label' => 'Tunai · Lunas',
                'pill' => 'ok',
                'count' => Payment::query()->where('payment_method', 'cash')->where('payment_status', 'paid')->count(),
            ],
            [
                'label' => 'Menunggu Bayar',
                'pill' => 'wait',
                'count' => Payment::query()->where('payment_status', 'pending')->count(),
            ],
            [
                'label' => 'Gagal / Kedaluwarsa',
                'pill' => 'no',
                'count' => Payment::query()->whereIn('payment_status', ['expired', 'failed'])->count(),
            ],
        ]);

        $topProducts = OrderItem::query()
            ->selectRaw('product_name, SUM(quantity) as total_sold')
            ->whereHas('order', fn ($q) => $q->where('order_status', '!=', 'cancelled'))
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->limit(6)
            ->get()
            ->map(fn ($row): array => [
                'name' => $row->product_name,
                'sold_count' => (int) $row->total_sold,
            ]);

        return view('admin.analisis', [
            'analytics' => [
                'revenue_formatted' => 'Rp' . number_format($totalRevenue, 0, ',', '.'),
                'orders_count' => $totalOrders,
                'average_order_formatted' => 'Rp' . number_format($averageOrder, 0, ',', '.'),
                'payment_success_rate' => $successRate,
            ],
            'salesTrend' => [
                'labels' => $labels,
                'current' => $current,
                'previous' => $previous,
            ],
            'paymentStatuses' => $paymentStatuses,
            'topProducts' => $topProducts,
        ]);
    }

    public function products(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $categoryId = $request->integer('category') ?: null;

        $query = Product::query()
            ->with('category:id,name')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->paginate(12)->withQueryString();
        $products->through(fn (Product $product): array => [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'category_id' => $product->category_id,
            'category' => ['name' => $product->category?->name ?? 'Tanpa kategori'],
            'price' => (float) $product->price,
            'price_formatted' => 'Rp' . number_format((float) $product->price, 0, ',', '.'),
            'stock' => (int) $product->stock,
            'is_available' => (bool) $product->is_available,
            'image_url' => $product->image ? Storage::url($product->image) : null,
            'status_label' => ! $product->is_available
                ? 'Nonaktif'
                : ($product->stock <= 0 ? 'Habis' : ($product->stock <= 5 ? 'Menipis' : 'Tersedia')),
            'pill_class' => ! $product->is_available
                ? 'done'
                : ($product->stock <= 0 ? 'no' : ($product->stock <= 5 ? 'wait' : 'ok')),
        ]);

        return view('admin.produk', [
            'products' => $products,
            'categories' => Category::query()
                ->withCount('products')
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'description', 'is_active']),
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('products', 'public')
            : null;

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_available' => $request->boolean('is_available'),
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            $product->update(['is_available' => false]);

            return redirect()->route('admin.products.index')
                ->with('success', "Produk \"{$product->name}\" dinonaktifkan karena sudah memiliki riwayat pesanan.");
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    public function users(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $roleInput = $request->input('role');

        $roleSlugMap = [
            'buyer' => 'pembeli',
            'cashier' => 'kasir',
            'kitchen' => 'dapur',
            'admin' => 'admin',
            'pembeli' => 'pembeli',
            'kasir' => 'kasir',
            'dapur' => 'dapur',
        ];
        $roleSlug = $roleSlugMap[$roleInput] ?? null;

        $query = User::query()->with('role:id,name,slug')->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($roleSlug) {
            $query->whereHas('role', fn ($q) => $q->where('slug', $roleSlug));
        }

        $users = $query->paginate(15)->withQueryString();
        $users->through(fn (User $user): array => [
            'id' => $user->id,
            'role_id' => $user->role_id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'role_label' => $user->role?->name ?? '-',
            'is_active' => (bool) $user->is_active,
            'is_self' => $user->id === $request->user()->id,
            'status_label' => $user->is_active ? 'Aktif' : 'Nonaktif',
            'pill_class' => $user->is_active ? 'ok' : 'no',
        ]);

        return view('admin.pengguna', [
            'users' => $users,
            'roles' => Role::query()->orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role_id' => $validated['role_id'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function updateUser(UserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $errors = [];

        if ($user->is($request->user())) {
            $selectedRoleSlug = Role::query()->whereKey($validated['role_id'])->value('slug');

            if ($selectedRoleSlug !== 'admin') {
                $errors['role_id'] = 'Anda tidak dapat menurunkan role akun sendiri.';
            }
        }

        if ($request->has('is_active')) {
            $errors['is_active'] = $user->is($request->user()) && ! $request->boolean('is_active')
                ? 'Anda tidak dapat menonaktifkan akun sendiri.'
                : 'Ubah status akun melalui tombol aktivasi.';
        }

        if ($errors !== []) {
            $oldInput = array_merge($request->except('password'), [
                'role_id' => $user->is($request->user()) ? $user->role_id : $validated['role_id'],
                'user_edit' => '1',
                'user_edit_id' => $user->id,
                'user_is_self' => $user->is($request->user()) ? '1' : '0',
            ]);

            return redirect()->route('admin.users.index')
                ->withErrors($errors)
                ->withInput($oldInput);
        }

        DB::transaction(function () use ($validated, $user): void {
            $data = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role_id' => $validated['role_id'],
            ];

            if (! empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $user->update($data);
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna \"{$user->name}\" berhasil diperbarui.");
    }

    public function toggleUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        $user->update(['is_active' => ! $user->is_active]);
        $state = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.users.index')
            ->with('success', "Akun \"{$user->name}\" berhasil {$state}.");
    }

    public function promotions(): View
    {
        $promotions = Promotion::query()
            ->latest('id')
            ->get()
            ->map(fn (Promotion $promo): array => [
                'id' => $promo->id,
                'code' => $promo->code,
                'name' => $promo->name,
                'description' => $promo->description ?? '',
                'discount_type' => $promo->discount_type,
                'discount_value' => (float) $promo->discount_value,
                'min_order_amount' => (float) $promo->min_order_amount,
                'max_discount' => $promo->max_discount !== null ? (float) $promo->max_discount : null,
                'start_date' => $promo->start_date?->format('Y-m-d') ?? '',
                'end_date' => $promo->end_date?->format('Y-m-d') ?? '',
                'is_active' => (bool) $promo->is_active,
                'orders_count' => $promo->orders()->count(),
            ])
            ->values();

        return view('admin.promosi', [
            'promotions' => $promotions,
        ]);
    }

    public function storePromotion(Request $request): RedirectResponse
    {
        $validated = $this->validatePromotion($request);

        Promotion::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'min_order_amount' => $validated['min_order_amount'] ?? 0,
            'max_discount' => $validated['max_discount'] ?? null,
            'start_date' => $validated['start_date'] . ' 00:00:00',
            'end_date' => $validated['end_date'] . ' 23:59:59',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.promotions.index')
            ->with('success', "Promosi \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function updatePromotion(Request $request, Promotion $promotion): RedirectResponse
    {
        $validated = $this->validatePromotion($request, $promotion->id);

        $promotion->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'min_order_amount' => $validated['min_order_amount'] ?? 0,
            'max_discount' => $validated['max_discount'] ?? null,
            'start_date' => $validated['start_date'] . ' 00:00:00',
            'end_date' => $validated['end_date'] . ' 23:59:59',
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promotions.index')
            ->with('success', "Promosi \"{$promotion->name}\" berhasil diperbarui.");
    }

    public function destroyPromotion(Promotion $promotion): RedirectResponse
    {
        if ($promotion->orders()->exists()) {
            $promotion->update(['is_active' => false]);

            return redirect()->route('admin.promotions.index')
                ->with('success', "Promosi \"{$promotion->name}\" dinonaktifkan karena sudah dipakai di pesanan.");
        }

        $name = $promotion->name;
        $promotion->delete();

        return redirect()->route('admin.promotions.index')
            ->with('success', "Promosi \"{$name}\" berhasil dihapus.");
    }

    public function history(AdminOrderReportRequest $request): View
    {
        $filters = $request->validated();
        $baseQuery = Order::query()->filterForAdminReport($filters);
        $paidOrdersQuery = (clone $baseQuery)->whereHas(
            'payments',
            fn ($payments) => $payments->where('payment_status', 'paid')
        );
        $pendingOrdersQuery = (clone $baseQuery)->whereHas(
            'payments',
            fn ($payments) => $payments->where('payment_status', 'pending')
        );
        $totalRevenue = (clone $paidOrdersQuery)->sum('total_amount');

        $orders = (clone $baseQuery)
            ->with([
                'user:id,name',
                'payments' => fn ($payments) => $payments
                    ->select(['id', 'order_id', 'payment_method', 'payment_status'])
                    ->orderByDesc('id'),
            ])
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.riwayat', [
            'orders' => $orders,
            'filters' => $filters,
            'reportSummary' => [
                'orders_count' => (clone $baseQuery)->count(),
                'paid_count' => $paidOrdersQuery->count(),
                'pending_count' => $pendingOrdersQuery->count(),
                'revenue_formatted' => 'Rp'.number_format((float) $totalRevenue, 0, ',', '.'),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePromotion(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('promotions', 'code')->ignore($ignoreId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    public static function orderStatusLabel(?string $status): string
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

    public static function orderPillClass(?string $status): string
    {
        return match ($status) {
            'waiting_payment' => 'wait',
            'confirmed', 'processing', 'ready' => 'ok',
            'cancelled' => 'no',
            default => 'done',
        };
    }
}
