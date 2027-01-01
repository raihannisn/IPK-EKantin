<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWorkspaceAndCsvTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private Role $buyerRole;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = $this->createRole('Admin', 'admin');
        $this->buyerRole = $this->createRole('Pembeli', 'pembeli');
        $this->admin = $this->createUser($this->adminRole, 'admin_task5');
    }

    public function test_admin_can_create_update_and_delete_products(): void
    {
        $category = $this->createCategory('Makanan', 'makanan');

        $this->actingAs($this->admin)
            ->post(route('admin.master.products.store'), [
                'category_id' => $category->id,
                'name' => 'Nasi Goreng',
                'slug' => 'nasi-goreng',
                'description' => 'Nasi goreng telur',
                'price' => 15000,
                'stock' => 12,
                'is_available' => '1',
            ])
            ->assertRedirect(route('admin.master.products.index'))
            ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

        $product = Product::query()->where('slug', 'nasi-goreng')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.master.products.update', $product), [
                'category_id' => $category->id,
                'name' => 'Nasi Goreng Spesial',
                'slug' => 'nasi-goreng-spesial',
                'price' => 18000,
                'stock' => 8,
                'is_available' => '1',
            ])
            ->assertRedirect(route('admin.master.products.index'))
            ->assertSessionHas('success', 'Produk berhasil diperbarui.');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Nasi Goreng Spesial',
            'slug' => 'nasi-goreng-spesial',
            'price' => 18000,
            'stock' => 8,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.master.products.destroy', $product))
            ->assertRedirect(route('admin.master.products.index'))
            ->assertSessionHas('success', 'Produk berhasil dihapus.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_create_update_and_delete_categories(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.master.categories.store'), [
                'name' => 'Cemilan',
                'slug' => 'cemilan',
                'description' => 'Makanan ringan',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.master.categories.index'))
            ->assertSessionHas('success', 'Kategori berhasil ditambahkan.');

        $category = Category::query()->where('slug', 'cemilan')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.master.categories.update', $category), [
                'name' => 'Camilan',
                'slug' => 'camilan',
                'description' => 'Aneka camilan',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.master.categories.index'))
            ->assertSessionHas('success', 'Kategori berhasil diperbarui.');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Camilan',
            'slug' => 'camilan',
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.master.categories.destroy', $category))
            ->assertRedirect(route('admin.master.categories.index'))
            ->assertSessionHas('success', 'Kategori berhasil dihapus.');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_update_and_delete_promotions(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.master.promotions.store'), $this->promotionData([
                'code' => 'hemat10',
                'name' => 'Hemat Sepuluh Persen',
            ]))
            ->assertRedirect(route('admin.master.promotions.index'))
            ->assertSessionHas('success', 'Promosi berhasil ditambahkan.');

        $promotion = Promotion::query()->where('code', 'HEMAT10')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.master.promotions.update', $promotion), $this->promotionData([
                'code' => 'HEMAT5000',
                'name' => 'Potongan Lima Ribu',
                'discount_type' => 'fixed',
                'discount_value' => 5000,
            ]))
            ->assertRedirect(route('admin.master.promotions.index'))
            ->assertSessionHas('success', 'Promosi berhasil diperbarui.');

        $this->assertDatabaseHas('promotions', [
            'id' => $promotion->id,
            'code' => 'HEMAT5000',
            'discount_type' => 'fixed',
            'discount_value' => 5000,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.master.promotions.destroy', $promotion))
            ->assertRedirect(route('admin.master.promotions.index'))
            ->assertSessionHas('success', 'Promosi berhasil dihapus.');

        $this->assertDatabaseMissing('promotions', ['id' => $promotion->id]);
    }

    public function test_admin_can_create_edit_role_and_deactivate_users_and_reject_duplicate_identity(): void
    {
        $cashierRole = $this->createRole('Kasir', 'kasir');
        $otherUser = $this->createUser($this->buyerRole, 'buyer_task5_other');

        $this->actingAs($this->admin)
            ->post(route('admin.master.users.store'), [
                'role_id' => $this->buyerRole->id,
                'name' => 'Pembeli Baru',
                'username' => 'pembeli_baru',
                'email' => 'pembeli-baru@example.test',
                'password' => 'password-baru-123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.master.users.index'))
            ->assertSessionHas('success', 'Pengguna berhasil ditambahkan.');

        $user = User::query()->where('username', 'pembeli_baru')->firstOrFail();
        $this->assertTrue(Hash::check('password-baru-123', $user->password));

        $this->actingAs($this->admin)
            ->put(route('admin.master.users.update', $user), [
                'role_id' => $cashierRole->id,
                'name' => 'Kasir Baru',
                'username' => 'pembeli_baru',
                'email' => 'pembeli-baru@example.test',
                'password' => '',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.master.users.index'))
            ->assertSessionHas('success', 'Data pengguna berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role_id' => $cashierRole->id,
            'name' => 'Kasir Baru',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.master.users.update', $user), [
                'role_id' => $cashierRole->id,
                'name' => 'Nama Tidak Tersimpan',
                'username' => $otherUser->username,
                'email' => $otherUser->email,
            ])
            ->assertSessionHasErrors(['username', 'email']);

        $this->assertSame('Kasir Baru', $user->fresh()->name);

        $this->actingAs($this->admin)
            ->delete(route('admin.master.users.destroy', $user))
            ->assertRedirect(route('admin.master.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => false,
        ]);
    }

    public function test_buyer_cashier_and_kitchen_roles_are_denied_admin_pages_and_actions(): void
    {
        $category = $this->createCategory('Makanan', 'makanan');
        $roles = [
            $this->buyerRole,
            $this->createRole('Kasir', 'kasir'),
            $this->createRole('Dapur', 'dapur'),
        ];

        $pages = [
            route('admin.master.products.index'),
            route('admin.master.categories.index'),
            route('admin.master.promotions.index'),
            route('admin.master.users.index'),
            route('admin.history'),
        ];
        $actions = [
            ['POST', route('admin.master.products.store'), [
                'category_id' => $category->id,
                'name' => 'Tidak Diizinkan',
                'price' => 1000,
                'stock' => 1,
            ]],
            ['POST', route('admin.master.categories.store'), ['name' => 'Tidak Diizinkan']],
            ['POST', route('admin.master.promotions.store'), $this->promotionData()],
            ['POST', route('admin.master.users.store'), [
                'role_id' => $this->buyerRole->id,
                'name' => 'Tidak Diizinkan',
                'username' => 'tidak_diizinkan',
                'email' => 'tidak-diizinkan@example.test',
                'password' => 'password123',
            ]],
            ['GET', route('admin.master.csv.products.export'), []],
            ['POST', route('admin.master.csv.categories.import'), [
                'file' => UploadedFile::fake()->createWithContent('categories.csv', "name,slug\nKategori,kategori\n"),
            ]],
        ];

        foreach ($roles as $role) {
            $user = $this->createUser($role, "{$role->slug}_task5");

            foreach ($pages as $page) {
                $this->actingAs($user)->get($page)->assertForbidden();
            }

            foreach ($actions as [$method, $url, $payload]) {
                $response = $method === 'GET'
                    ? $this->actingAs($user)->get($url)
                    : $this->actingAs($user)->post($url, $payload);

                $response->assertForbidden();
            }
        }
    }

    public function test_admin_can_export_products_categories_users_promotions_and_order_report(): void
    {
        $category = $this->createCategory('Makanan', 'makanan');
        $this->createProduct($category, 'Nasi Goreng', 'nasi-goreng');
        $buyer = $this->createUser($this->buyerRole, 'buyer_export_task5');
        $promotion = Promotion::create($this->promotionData(['code' => 'EXPORT10']));
        $order = Order::create([
            'order_number' => 'IPK-EXPORT-0001',
            'user_id' => $buyer->id,
            'promotion_id' => $promotion->id,
            'subtotal' => 20000,
            'discount_amount' => 2000,
            'total_amount' => 18000,
            'order_status' => 'confirmed',
        ]);
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'cash',
            'amount' => 18000,
            'payment_status' => 'paid',
        ]);

        $exports = [
            route('admin.master.csv.products.export') => 'id,category_slug,name,slug,price,stock,is_available',
            route('admin.master.csv.categories.export') => 'id,name,slug,description,is_active',
            route('admin.master.csv.users.export') => 'id,role,name,username,email,phone,is_active',
            route('admin.master.csv.promotions.export') => 'id,code,name,discount_type,discount_value,min_order_amount,max_discount,start_date,end_date,is_active',
            route('admin.history.export') => 'order_number,buyer_name,total_amount,payment_method,payment_status,order_status,created_at',
        ];

        $orderReportUrl = route('admin.history.export');
        $orderReportCsv = '';

        foreach ($exports as $url => $header) {
            $csv = $this->actingAs($this->admin)
                ->get($url)
                ->assertOk()
                ->assertHeader('content-type', 'text/csv; charset=UTF-8')
                ->streamedContent();

            $this->assertStringContainsString($header, $csv);

            if ($url === $orderReportUrl) {
                $orderReportCsv = $csv;
            }
        }

        $this->assertStringContainsString('IPK-EXPORT-0001', $orderReportCsv);
    }

    public function test_csv_imports_keep_valid_rows_and_report_invalid_rows(): void
    {
        $categoryCsv = UploadedFile::fake()->createWithContent(
            'categories.csv',
            "name,slug,is_active\nMinuman,minuman,1\n,baris-kosong,1\n"
        );

        $this->followingRedirects()
            ->actingAs($this->admin)
            ->post(route('admin.master.csv.categories.import'), [
                'file' => $categoryCsv,
                'return_to' => 'products',
            ])
            ->assertOk()
            ->assertSee('1 baris berhasil, 1 baris gagal')
            ->assertSee('Baris 3');

        $category = Category::query()->where('slug', 'minuman')->firstOrFail();
        $productCsv = UploadedFile::fake()->createWithContent(
            'products.csv',
            "category_slug,name,slug,price,stock,is_available\nminuman,Es Teh,es-teh,5000,10,1\nminuman,,invalid,1000,1,1\n"
        );

        $this->followingRedirects()
            ->actingAs($this->admin)
            ->post(route('admin.master.csv.products.import'), [
                'file' => $productCsv,
                'return_to' => 'products',
            ])
            ->assertOk()
            ->assertSee('1 baris berhasil, 1 baris gagal')
            ->assertSee('Baris 3');

        $this->assertDatabaseHas('products', [
            'category_id' => $category->id,
            'slug' => 'es-teh',
            'name' => 'Es Teh',
        ]);
        $this->assertDatabaseMissing('products', ['slug' => 'invalid']);
    }

    public function test_buyer_can_update_profile_and_upload_profile_photo(): void
    {
        Storage::fake('public');
        $buyer = $this->createUser($this->buyerRole, 'buyer_profile_task5');

        $this->actingAs($buyer)
            ->put(route('profil.update'), [
                'nama' => 'Pembeli Diperbarui',
                'email' => 'buyer-updated@example.test',
                'telepon' => '081234567890',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $buyer->id,
            'name' => 'Pembeli Diperbarui',
            'email' => 'buyer-updated@example.test',
            'phone' => '081234567890',
        ]);

        $photo = UploadedFile::fake()->createWithContent(
            'profil.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );
        $this->actingAs($buyer)
            ->post(route('profil.photo'), ['foto' => $photo])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('success', 'Foto profil berhasil diperbarui.');

        $photoPath = $buyer->fresh()->profile_photo;
        $this->assertNotNull($photoPath);
        Storage::disk('public')->assertExists($photoPath);
    }

    private function createRole(string $name, string $slug): Role
    {
        return Role::create(['name' => $name, 'slug' => $slug]);
    }

    private function createUser(Role $role, string $username): User
    {
        return User::create([
            'role_id' => $role->id,
            'name' => str_replace('_', ' ', ucwords($username, '_')),
            'username' => $username,
            'email' => "{$username}@example.test",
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

    private function promotionData(array $overrides = []): array
    {
        return array_merge([
            'code' => 'TASK5PROMO',
            'name' => 'Promosi Task 5',
            'description' => 'Diskon untuk pengujian',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'min_order_amount' => 10000,
            'max_discount' => 5000,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'is_active' => '1',
        ], $overrides);
    }
}
