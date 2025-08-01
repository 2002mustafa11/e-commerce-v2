<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductReview;
use App\Models\Product;
use App\Models\User;

class ProductReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::pluck('id')->toArray();
        $products = Product::pluck('id')->toArray();

        // أنشئ لكل منتج مراجعات عشوائية من مستخدمين مختلفين
        foreach ($products as $productId) {
            $numberOfReviews = rand(2, 5); // عدد عشوائي من المراجعات لكل منتج

            for ($i = 0; $i < $numberOfReviews; $i++) {
                ProductReview::create([
                    'user_id' => $users[array_rand($users)],
                    'product_id' => $productId,
                    'rating' => rand(1, 5),
                    'comment' => fake()->optional()->sentence(),
                ]);
            }
        }
    }
}
