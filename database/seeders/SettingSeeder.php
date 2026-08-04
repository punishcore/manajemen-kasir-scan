<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'store_name',                  'value' => 'Kasirku'],
            ['key' => 'store_address',               'value' => 'Jl. Contoh No. 1, Kota'],
            ['key' => 'store_phone',                 'value' => '08123456789'],
            ['key' => 'low_stock_default_threshold', 'value' => '5'],
            ['key' => 'receipt_footer',              'value' => 'Terima kasih telah berbelanja!'],
        ];

        foreach ($settings as $s) {
            Setting::firstOrCreate(['key' => $s['key']], $s);
        }
    }
}
