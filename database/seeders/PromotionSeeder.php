<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Promotion;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promotions = [
            [
                'code' => 'IPK2026',       
                'name' => 'Diskon 15%',       
                'description' => 'Potongan 15% untuk minimal pembelian Rp50.000 (maks. Rp15.000)',       
                'discount_type' => 'percentage',       
                'discount_value' => 10,       
                'min_order_amount' => 50000,       
                'max_discount' => 15000,       
                'start_date' => now()->subDay(),       
                'end_date' => now()->addMonths(3),       
                'is_active' => true,       
            ],
            [
                'code' => 'IPKKENYANG',       
                'name' => 'Potongan Langsung Rp10.000',       
                'description' => 'Potongan 15% untuk minimal pembelian Rp50.000 (maks. Rp15.000)',       
                'discount_type' => 'fixed',       
                'discount_value' => 10000,       
                'min_order_amount' => 30000,       
                'max_discount' => null,       
                'start_date' => now()->subDay(),       
                'end_date' => now()->addMonths(3),       
                'is_active' => true,       
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }
    }
}
