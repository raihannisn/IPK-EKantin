<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan Berat', 'description' => 'Aneka makanan Nasi, mie, dan lauk pauk mengenyangkan.'],
            ['name' => 'Minuman', 'description' => 'Minuman dingin dan juga hangat tersedia di kami.'],
            ['name' => 'Cemilan', 'description' => 'Cemilan yang menemani kalian pada saat jam kosong.'],
            ['name' => 'Paket Hemat', 'description' => 'Kombinasi makanan dan minuman dengan harga lebih hemat.'],

        ];

        foreach ($categories as $category) {
            $slug = Str::slug($category['name']);

            Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
