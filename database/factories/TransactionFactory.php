<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'kode_transaksi' => fake()->word(),
            'user_id' => User::factory(),
            'total_harga' => fake()->numberBetween(-10000, 10000),
            'bayar' => fake()->numberBetween(-10000, 10000),
            'kembalian' => fake()->numberBetween(-10000, 10000),
            'metode_pembayaran' => fake()->randomElement(["cash","qris","transfer"]),
        ];
    }
}
