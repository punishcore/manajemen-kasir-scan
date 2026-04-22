<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockLogFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'tipe' => fake()->randomElement(["masuk","keluar"]),
            'jumlah' => fake()->numberBetween(-10000, 10000),
            'keterangan' => fake()->text(),
        ];
    }
}
