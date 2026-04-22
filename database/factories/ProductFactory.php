<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'barcode' => fake()->word(),
            'nama_barang' => fake()->word(),
            'category_id' => Category::factory(),
            'supplier_id' => Supplier::factory(),
            'harga_beli' => fake()->numberBetween(-10000, 10000),
            'harga_jual' => fake()->numberBetween(-10000, 10000),
            'stok' => fake()->numberBetween(-10000, 10000),
            'garansi_bulan' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
