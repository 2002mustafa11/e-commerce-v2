<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Promotion;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء بعض العروض
        $promotions = [
            [
                'title' => 'خصم رمضان',
                'type' => 'percentage',
                'value' => 15,
                'starts_at' => now()->subDays(3),
                'expires_at' => now()->addDays(7),
                'free_shipping' => true,
            ],
            [
                'title' => 'عرض خاص - 50 ريال خصم',
                'type' => 'fixed',
                'value' => 50,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addDays(3),
                'free_shipping' => false,
            ]
        ];

        foreach ($promotions as $data) {
            $promotion = Promotion::create($data);

            // اختار 5 منتجات عشوائياً واربطهم بهذا العرض
            $productIds = Product::inRandomOrder()->take(5)->pluck('id');
            $promotion->products()->syncWithoutDetaching($productIds);
        }
    }
}
