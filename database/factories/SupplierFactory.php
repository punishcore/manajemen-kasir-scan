<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nama_supplier' => fake()->word(),
            'kontak' => fake()->word(),
            'alamat' => fake()->text(),
        ];
    }
}
