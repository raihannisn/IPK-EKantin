<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function catalog(Request $request): View
    {
        $query = Product::query()
            ->with('category')
            ->where('is_available', true);

        $search = trim((string) ($request->input('q', $request->input('search', ''))));
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        match ($request->string('urutan')->toString()) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            'nama'     => $query->orderBy('name', 'asc'),
            default    => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $produk = $products->through(function (Product $product): array {
            $meta = array_values(array_filter([
                $product->category?->name,
                $product->stock > 0 ? "Stok {$product->stock}" : 'Stok habis',
            ]));

            return [
                'id'       => $product->id,
                'nama'     => $product->name,
                'harga'    => (float) $product->price,
                'stok'     => (int) $product->stock,
                'meta'     => $meta,
                'gambar'   => $this->formatImagePath($product->image),
                'tersedia' => $product->is_available && $product->stock > 0,
            ];
        });

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_available', true)->where('stock', '>', 0)])
            ->orderBy('name')
            ->get();

        $keranjang = $this->getBuyerCartItems($request);

        return view('buyer.beranda', compact('products', 'produk', 'categories', 'keranjang'));
    }

    public function catalogShow(Product $product): View
    {
        abort_unless($product->is_available, 404);
        $product->load('category');

        $produk = [
            'id'          => $product->id,
            'nama'        => $product->name,
            'harga'       => (float) $product->price,
            'stok'        => (int) $product->stock,
            'deskripsi'   => $product->description,
            'gambar'      => $this->formatImagePath($product->image),
            'category_id' => $product->category_id,
            'kategori'    => $product->category?->name ?? 'Menu',
            'tersedia'    => $product->is_available && $product->stock > 0,
        ];

        return view('buyer.produk.show', compact('product', 'produk'));
    }

    public function index(Request $request): View
    {
        $query = Product::query()->with('category');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.master.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.master.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name'], $data['slug'] ?? null);
        $data['is_available'] = $request->boolean('is_available', true);
        $stock = (int) $data['stock'];
        unset($data['stock']);

        $newImagePath = null;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store('products', 'public');
                $data['image'] = $newImagePath;
            }

            DB::transaction(function () use ($data, $stock) {
                $product = new Product($data);
                $product->stock = $stock;
                $product->save();
            });

            return redirect()
                ->route('admin.master.products.index')
                ->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            Log::error('Gagal membuat produk', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan produk.');
        }
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.master.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name'], $data['slug'] ?? null, $product->id);
        $data['is_available'] = $request->boolean('is_available', $product->is_available);
        $stock = (int) $data['stock'];
        unset($data['stock']);

        $oldImage = $product->image;
        $newImagePath = null;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store('products', 'public');
                $data['image'] = $newImagePath;
            }

            DB::transaction(function () use ($product, $data, $stock) {
                $product->fill($data);
                $product->stock = $stock;
                $product->save();
            });

            if ($newImagePath && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            return redirect()
                ->route('admin.master.products.index')
                ->with('success', 'Produk berhasil diperbarui.');
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            Log::error('Gagal memperbarui produk', ['product_id' => $product->id, 'error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui produk.');
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            $product->update(['is_available' => false]);

            return redirect()
                ->route('admin.master.products.index')
                ->with('warning', 'Produk sudah tercatat di transaksi, jadi dinonaktifkan (bukan dihapus permanen).');
        }

        try {
            $oldImage = $product->image;
            $product->delete();

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            return redirect()
                ->route('admin.master.products.index')
                ->with('success', 'Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus produk', ['product_id' => $product->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Terjadi kesalahan saat menghapus produk.');
        }
    }

    private function generateUniqueSlug(string $name, ?string $customSlug, ?int $ignoreId = null): string
    {
        $base = Str::slug($customSlug ?: $name);
        $slug = $base !== '' ? $base : 'produk';
        $counter = 1;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function formatImagePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'assets/', 'storage/'])) {
            return $path;
        }

        return 'storage/' . ltrim($path, '/');
    }

    private function getBuyerCartItems(Request $request): array
    {
        $user = $request->user();
        if (! $user || $user->role?->slug !== 'pembeli') {
            return [];
        }

        $cart = $user->cart;
        if (! $cart) {
            return [];
        }

        $cart->load(['items.product.category']);

        return $cart->items->map(function ($item): array {
            return [
                'id'           => $item->id,
                'cart_item_id' => $item->id,
                'product_id'   => $item->product_id,
                'nama'         => $item->product?->name ?? 'Produk',
                'kantin'       => $item->product?->category?->name ?? 'Menu Kantin',
                'harga'        => (float) ($item->product?->price ?? $item->unit_price),
                'qty'          => (int) $item->quantity,
                'gambar'       => $this->formatImagePath($item->product?->image),
            ];
        })->values()->all();
    }
}