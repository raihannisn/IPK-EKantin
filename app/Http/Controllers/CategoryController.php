<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::query()->withCount('products');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->latest()->paginate(12)->withQueryString();

        return view('admin.master.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.master.categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name'], $data['slug'] ?? null);
        $data['is_active'] = $request->boolean('is_active', true);

        try {
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('categories', 'public');
            }

            Category::create($data);

            return $this->redirectToList($request)
                ->with('success', 'Kategori berhasil ditambahkan.');
        } catch (\Throwable $e) {
            Log::error('Gagal membuat kategori', ['error' => $e->getMessage()]);

            return $this->redirectToList($request)
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan kategori.');
        }
    }

    public function edit(Category $category): View
    {
        return view('admin.master.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name'], $data['slug'] ?? null, $category->id);
        $data['is_active'] = $request->boolean('is_active', $category->is_active);

        $newImagePath = null;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store('categories', 'public');
                $data['image'] = $newImagePath;
            }

            $category->update($data);

            if ($newImagePath && $category->getOriginal('image')) {
                Storage::disk('public')->delete($category->getOriginal('image'));
            }

            return $this->redirectToList($request)
                ->with('success', 'Kategori berhasil diperbarui.');
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            Log::error('Gagal memperbarui kategori', ['category_id' => $category->id, 'error' => $e->getMessage()]);

            return $this->redirectToList($request)
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui kategori.');
        }
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return $this->redirectToList($request)
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        try {
            $oldImage = $category->image;
            $category->delete();

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            return $this->redirectToList($request)
                ->with('success', 'Kategori berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus kategori', ['category_id' => $category->id, 'error' => $e->getMessage()]);

            return $this->redirectToList($request)
                ->with('error', 'Terjadi kesalahan saat menghapus kategori.');
        }
    }

    private function redirectToList(Request $request): RedirectResponse
    {
        $route = $request->input('return_to') === 'products'
            ? 'admin.products.index'
            : 'admin.master.categories.index';

        return redirect()->route($route);
    }

    private function generateUniqueSlug(string $name, ?string $customSlug, ?int $ignoreId = null): string
    {
        $base = Str::slug($customSlug ?: $name);
        $slug = $base !== '' ? $base : 'kategori';
        $counter = 1;

        while (
            Category::query()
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
