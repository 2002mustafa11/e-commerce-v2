<?php

namespace Database\Seeders;

use App\Models\Discount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DiscountsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $discounts = [
            // خصم نسبة مئوية عام
            [
                'code' => 'WELCOME20',
                'type' => 'percentage',
                'value' => 20,
                'max_usage' => 100,
                'used_count' => 0,
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addMonth(),
            ],

            // خصم ثابت على الشحن
            [
                'code' => 'FREESHIP',
                'type' => 'fixed',
                'value' => 50,
                'max_usage' => 200,
                'used_count' => 42,
                'starts_at' => Carbon::now()->subDays(15),
                'expires_at' => Carbon::now()->addDays(15),
            ],

            // خصم خاص بالأعياد
            [
                'code' => 'RAMADAN25',
                'type' => 'percentage',
                'value' => 25,
                'max_usage' => 500,
                'used_count' => 387,
                'starts_at' => Carbon::now()->subDays(10),
                'expires_at' => Carbon::now()->addDays(5),
            ],

            // خصم بدون تاريخ انتهاء
            [
                'code' => 'LOYAL10',
                'type' => 'percentage',
                'value' => 10,
                'max_usage' => 1000,
                'used_count' => 256,
                'starts_at' => Carbon::now()->subMonth(),
                'expires_at' => null,
            ],

            // خصم منتهي الصلاحية
            [
                'code' => 'SUMMER2023',
                'type' => 'percentage',
                'value' => 15,
                'max_usage' => 300,
                'used_count' => 300,
                'starts_at' => Carbon::now()->subMonths(3),
                'expires_at' => Carbon::now()->subMonth(),
            ],

            // خصم لم يبدأ بعد
            [
                'code' => 'NEWYEAR2024',
                'type' => 'fixed',
                'value' => 100,
                'max_usage' => 150,
                'used_count' => 0,
                'starts_at' => Carbon::now()->addDays(10),
                'expires_at' => Carbon::now()->addMonth(),
            ],
        ];

        foreach ($discounts as $discount) {
            Discount::create($discount);
        }

        $this->command->info('تم إنشاء أكواد الخصم بنجاح!');
    }
}