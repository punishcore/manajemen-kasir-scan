<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $minuman   = Category::where('name', 'Minuman')->value('id');
        $makanan   = Category::where('name', 'Makanan')->value('id');
        $rokok     = Category::where('name', 'Rokok')->value('id');
        $sembako   = Category::where('name', 'Sembako')->value('id');
        $kebersihan = Category::where('name', 'Kebersihan')->value('id');

        $products = [
            // Minuman
            [
                'category_id'         => $minuman,
                'name'                => 'Aqua 600ml',
                'sku'                 => 'AQU-600',
                'barcode'             => '8991133100897',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 2500,
                'sell_price'          => 4000,
                'stock'               => 100,
                'unit'                => 'pcs',
                'low_stock_threshold' => 10,
                'is_active'           => true,
            ],
            [
                'category_id'         => $minuman,
                'name'                => 'Teh Botol Sosro 350ml',
                'sku'                 => 'TBS-350',
                'barcode'             => '8992753005088',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 3500,
                'sell_price'          => 5000,
                'stock'               => 60,
                'unit'                => 'pcs',
                'low_stock_threshold' => 10,
                'is_active'           => true,
            ],
            [
                'category_id'         => $minuman,
                'name'                => 'Coca-Cola 390ml',
                'sku'                 => 'CCL-390',
                'barcode'             => '5449000048226',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 5000,
                'sell_price'          => 7000,
                'stock'               => 48,
                'unit'                => 'pcs',
                'low_stock_threshold' => 6,
                'is_active'           => true,
            ],
            // Makanan
            [
                'category_id'         => $makanan,
                'name'                => 'Indomie Goreng',
                'sku'                 => 'IDM-GRG',
                'barcode'             => '8996001300405',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 2800,
                'sell_price'          => 3500,
                'stock'               => 200,
                'unit'                => 'pcs',
                'low_stock_threshold' => 20,
                'is_active'           => true,
            ],
            [
                'category_id'         => $makanan,
                'name'                => 'Chitato Sapi Panggang 68g',
                'sku'                 => 'CHT-SP68',
                'barcode'             => '8990000118002',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 7000,
                'sell_price'          => 9500,
                'stock'               => 30,
                'unit'                => 'pcs',
                'low_stock_threshold' => 5,
                'is_active'           => true,
            ],
            [
                'category_id'         => $makanan,
                'name'                => 'Roti Tawar Sari Roti',
                'sku'                 => 'SRT-TW',
                'barcode'             => '8992735100015',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 12000,
                'sell_price'          => 15000,
                'stock'               => 15,
                'unit'                => 'pcs',
                'low_stock_threshold' => 3,
                'is_active'           => true,
            ],
            // Rokok
            [
                'category_id'         => $rokok,
                'name'                => 'Sampoerna A Mild 16',
                'sku'                 => 'SAM-A16',
                'barcode'             => '8993475003022',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 22000,
                'sell_price'          => 25000,
                'stock'               => 50,
                'unit'                => 'bungkus',
                'low_stock_threshold' => 5,
                'is_active'           => true,
            ],
            [
                'category_id'         => $rokok,
                'name'                => 'Gudang Garam Merah 12',
                'sku'                 => 'GGM-12',
                'barcode'             => '8992775301225',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 18000,
                'sell_price'          => 21000,
                'stock'               => 4,   // sengaja menipis
                'unit'                => 'bungkus',
                'low_stock_threshold' => 5,
                'is_active'           => true,
            ],
            // Sembako
            [
                'category_id'         => $sembako,
                'name'                => 'Minyak Goreng Bimoli 1L',
                'sku'                 => 'BML-1L',
                'barcode'             => '8993044504016',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 18000,
                'sell_price'          => 21000,
                'stock'               => 25,
                'unit'                => 'botol',
                'low_stock_threshold' => 5,
                'is_active'           => true,
            ],
            [
                'category_id'         => $sembako,
                'name'                => 'Gula Pasir 1kg',
                'sku'                 => 'GUL-1KG',
                'barcode'             => 'GUL-PASIR-1KG',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 13000,
                'sell_price'          => 15000,
                'stock'               => 0,   // sengaja habis
                'unit'                => 'kg',
                'low_stock_threshold' => 5,
                'is_active'           => true,
            ],
            // Kebersihan
            [
                'category_id'         => $kebersihan,
                'name'                => 'Sabun Lifebuoy 85g',
                'sku'                 => 'LFB-85',
                'barcode'             => '8999999035451',
                'barcode_type'        => 'barcode',
                'purchase_price'      => 3500,
                'sell_price'          => 5000,
                'stock'               => 40,
                'unit'                => 'pcs',
                'low_stock_threshold' => 5,
                'is_active'           => true,
            ],
        ];

        foreach ($products as $data) {
            Product::firstOrCreate(['barcode' => $data['barcode']], $data);
        }
    }
}
