<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use App\Models\ProductColorSize;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // تأكد من وجود بيانات أساسية
        $category = Category::firstOrCreate(['name' => 'wristwatch','description'=>'description']);
        $brand = Brand::firstOrCreate(['name' => 'Men']);
        $colors = Color::factory()->count(3)->create();
        // $colors = Color::factory()->count(3)->create();
        $sizes = Size::factory()->count(3)->create();
        // $sizes = Size::factory()->count(3)->create();

        // أنشئ 5 منتجات
        for ($i = 1; $i <= 10; $i++) {
            $product = Product::create([
                'name' => 'Product ' . $i,
                'description' => 'description Product ' . $i,
                'price' => rand(100, 500),
                'category_id' => $category->id,
                'brand_id' => $brand->id,
            ]);

            // ربط الألوان والمقاسات
            foreach ($colors as $color) {
                foreach ($sizes as $size) {
                    ProductColorSize::create([
                        'product_id' => $product->id,
                        'color_id' => $color->id,
                        'size_id' => $size->id,
                        'stock_quantity' => rand(5, 20),
                    ]);
                }
            }

            // إضافة صورة وهمية لكل منتج
            ProductImage::create([
                'product_id' => $product->id,
                'url' => 'furniture_0'.$product->id.'.jpg', // يجب رفع صورة إلى public/storage/products/sample.jpg
            ]);
        }
    }
}
