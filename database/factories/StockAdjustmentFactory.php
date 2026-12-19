<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockAdjustmentFactory extends Factory
{
    public function definition(): array
    {
        $previousStock = fake()->numberBetween(5, 100);
        $quantity = fake()->numberBetween(1, 20);

        return [
            'product_id' => Product::factory(),
            'user_id' => User::factory(),
            'quantity' => $quantity,
            'previous_stock' => $previousStock,
            'new_stock' => $previousStock + $quantity,
            'reason' => fake()->sentence(),
        ];
    }
}
