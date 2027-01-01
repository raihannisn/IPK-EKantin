<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $products = [
            ['category' => 'makanan-berat', 'name' => 'Nasi Goreng Special', 'price' => 15000, 'stock' => 20, 'description' => 'Nasi Sama Ayam Suwir, telur, sayur.'],
            ['category' => 'makanan-berat', 'name' => 'Mie Goreng', 'price' => 10000, 'stock' => 40, 'description' => 'Mie goreng pakai telur dan sayur.'],
            ['category' => 'makanan-berat', 'name' => 'Ayam Geprek Sambal Matah', 'price' => 18000, 'stock' => 80, 'description' => 'Ayam cripsy geprek, nasi hangat, dan sambel matah.'],
            ['category' => 'minuman', 'name' => 'Thai Tea', 'price' => 15000, 'stock' => 17, 'description' => 'Susu kental manis dicampur dengan Teh manis.'],
            ['category' => 'minuman', 'name' => 'Kopi Americano', 'price' => 10000, 'stock' => 20, 'description' => 'Espresso 1/2 shor beserta air panas atau dingin.'],
            ['category' => 'minuman', 'name' => 'Lemon Tea', 'price' => 15000, 'stock' => 20, 'description' => 'Perasan jeruk lemon dengan es batu.'],
            ['category' => 'cemilan', 'name' => 'French Fries', 'price' => 18000, 'stock' => 20, 'description' => 'Kentang goreng renyah disajikan dengan saus sambal.'],
            ['category' => 'cemilan', 'name' => 'Cireng Rujak', 'price' => 15000, 'stock' => 20, 'description' => 'Cireng kenyal dan empuk disajikan dengan saus rujak.'],
            ['category' => 'paket-hemat', 'name' => 'Paket Kenyang 1', 'price' => 30000, 'stock' => 15, 'description' => 'Nasi Goreng Spesial ditambah Es Teh Manis.'],
        ];
        
        foreach ($products as $item) {
            $slug = Str::slug($item['name']);

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category']],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_available' => true,
                ]
            );
        }
    }
}
