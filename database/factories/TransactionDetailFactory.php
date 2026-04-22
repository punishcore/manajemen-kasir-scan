<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'transaction_id' => Transaction::factory(),
            'product_id' => Product::factory(),
            'qty' => fake()->numberBetween(-10000, 10000),
            'harga' => fake()->numberBetween(-10000, 10000),
            'subtotal' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
