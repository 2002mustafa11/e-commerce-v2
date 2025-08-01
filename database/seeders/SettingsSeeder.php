<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'home_products_limit',
                'value' => '8',
            ],
            [
                'key' => 'theme_color',
                'value' => '#0d6efd',
            ],
            [
                'key' => 'site_name',
                'value' => 'متجري الإلكتروني',
            ],
            [
                'key' => 'contact_email',
                'value' => 'admin@example.com',
            ],
            [
                'key' => 'maintenance_mode',
                'value' => '0',
            ],
            [
                'key' => 'home_banner_text',
                'value' => 'أهلاً بكم في متجرنا',
            ],
            [
                'key' => 'footer_text',
                'value' => 'جميع الحقوق محفوظة © 2025',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
