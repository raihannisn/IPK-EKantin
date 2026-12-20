<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Mengelola data, menu, promo, pengguna, dan laporan.',
                'is_active' => true,
            ],
            [
                'name' => 'Kasir',
                'slug' => 'kasir',
                'description' => 'Memantau pembayaran dan mengonfirmasi transaksi tunai serta audit.',
                'is_active' => true,
            ],
            [
                'name' => 'Petugas Dapur',
                'slug' => 'dapur',
                'description' => 'Memproses pesanan yang sudah terkonfirmasi hingga selesai',
                'is_active' => true,
            ],
            [
                'name' => 'Pembeli',
                'slug' => 'pembeli',
                'description' => 'Melihat menu, mengelola keranjang, dan membuat pesanan',
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
