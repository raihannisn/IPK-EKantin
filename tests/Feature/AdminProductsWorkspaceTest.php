<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminProductsWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_categories_from_products_page(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.master.categories.store'), [
                'name' => 'Makanan Ringan',
                'slug' => 'makanan-ringan',
                'description' => 'Camilan kantin',
                'is_active' => '1',
                'return_to' => 'products',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Kategori berhasil ditambahkan.');

        $category = Category::query()->where('slug', 'makanan-ringan')->firstOrFail();
        $this->assertModelExists($category);

        $this->actingAs($admin)
            ->put(route('admin.master.categories.update', $category), [
                'name' => 'Camilan',
                'slug' => 'camilan',
                'description' => 'Camilan favorit',
                'is_active' => '0',
                'return_to' => 'products',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Kategori berhasil diperbarui.');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Camilan',
            'slug' => 'camilan',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.master.categories.destroy', $category), ['return_to' => 'products'])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Kategori berhasil dihapus.');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_with_products_cannot_be_deleted_from_products_page(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory('Makanan', 'makanan');
        $this->createProduct($category, 'Nasi Goreng', 'nasi-goreng');

        $this->actingAs($admin)
            ->delete(route('admin.master.categories.destroy', $category), ['return_to' => 'products'])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');

        $this->assertModelExists($category);
    }

    public function test_admin_products_import_redirects_to_workspace_with_row_summary(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory('Makanan', 'makanan');
        $csv = UploadedFile::fake()->createWithContent(
            'products.csv',
            "category_slug,name,slug,price,stock,is_available\nmakanan,Nasi Goreng,nasi-goreng,15000,4,1\nmakanan,,kosong,1000,1,1\n"
        );

        $this->followingRedirects()
            ->actingAs($admin)
            ->post(route('admin.master.csv.products.import'), [
                'file' => $csv,
                'return_to' => 'products',
            ])
            ->assertOk()
            ->assertSee('1 baris berhasil dan 1 baris gagal')
            ->assertSee('Baris 3');

        $this->assertDatabaseHas('products', [
            'category_id' => $category->id,
            'slug' => 'nasi-goreng',
            'name' => 'Nasi Goreng',
        ]);
    }

    public function test_admin_category_import_redirects_to_workspace_with_row_summary(): void
    {
        $admin = $this->createAdmin();
        $csv = UploadedFile::fake()->createWithContent(
            'categories.csv',
            "name,slug,is_active\nMinuman,minuman,1\n,tidak-valid,1\n"
        );

        $this->followingRedirects()
            ->actingAs($admin)
            ->post(route('admin.master.csv.categories.import'), [
                'file' => $csv,
                'return_to' => 'products',
            ])
            ->assertOk()
            ->assertSee('1 baris berhasil dan 1 baris gagal')
            ->assertSee('Baris 3');

        $this->assertDatabaseHas('categories', [
            'slug' => 'minuman',
            'name' => 'Minuman',
        ]);
    }

    public function test_products_page_exposes_csv_controls_and_uses_server_side_search_category_and_pagination(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory('Makanan', 'makanan');
        $otherCategory = $this->createCategory('Minuman', 'minuman');

        foreach (range(1, 13) as $number) {
            $this->createProduct($category, "Menu {$number}", "menu-{$number}");
        }

        $this->createProduct($otherCategory, 'Es Teh', 'es-teh');

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['q' => 'Menu', 'category' => $category->id, 'page' => 2]))
            ->assertOk()
            ->assertSee('Impor produk')
            ->assertSee('Impor kategori')
            ->assertSee('Ekspor Produk CSV')
            ->assertSee('Ekspor Kategori CSV')
            ->assertViewHas('products', fn ($products): bool => $products->total() === 13
                && $products->currentPage() === 2
                && $products->count() === 1);
    }

    public function test_admin_can_export_products_and_categories_csv(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory('Makanan', 'makanan');
        $product = $this->createProduct($category, 'Nasi Goreng', 'nasi-goreng');

        $productCsv = $this->actingAs($admin)
            ->get(route('admin.master.csv.products.export'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('category_slug,name,slug,price,stock,is_available', $productCsv);
        $this->assertStringContainsString('makanan,"Nasi Goreng",nasi-goreng', $productCsv);

        $categoryCsv = $this->actingAs($admin)
            ->get(route('admin.master.csv.categories.export'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('name,slug,description,is_active', $categoryCsv);
        $this->assertStringContainsString('Makanan,makanan', $categoryCsv);
        $this->assertModelExists($product);
    }

    private function createAdmin(): User
    {
        $adminRole = Role::query()->firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin']
        );

        return User::create([
            'role_id' => $adminRole->id,
            'name' => 'Admin Produk',
            'username' => 'admin_produk',
            'email' => 'admin-produk@example.com',
            'password' => 'password123',
            'is_active' => true,
        ]);
    }

    private function createCategory(string $name, string $slug): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => $slug,
            'is_active' => true,
        ]);
    }

    private function createProduct(Category $category, string $name, string $slug): Product
    {
        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'price' => 15000,
            'stock' => 10,
            'is_available' => true,
        ]);
    }
}
