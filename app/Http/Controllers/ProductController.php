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
            ->where('is_available', true)
            ->where('stock', '>', 0);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('catalog.products.index', compact('products', 'categories'));
    }

    public function catalogShow(Product $product): View
    {
        abort_unless($product->is_available, 404);
        $product->load('category');

        return view('catalog.products.show', compact('product'));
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
}