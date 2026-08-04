<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Minuman',       'description' => 'Air mineral, jus, minuman ringan'],
            ['name' => 'Makanan',       'description' => 'Snack, roti, makanan ringan'],
            ['name' => 'Rokok',         'description' => 'Rokok dan produk tembakau'],
            ['name' => 'Sembako',       'description' => 'Beras, minyak, gula, garam'],
            ['name' => 'Kebersihan',    'description' => 'Sabun, sampo, detergen, tisu'],
            ['name' => 'Alat Tulis',    'description' => 'Pulpen, buku, pensil'],
            ['name' => 'Lain-lain',     'description' => 'Produk lainnya'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
