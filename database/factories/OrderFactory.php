<?php

namespace Database\Factories;

use App\Models\OrderStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status_id' => OrderStatus::query()->value('id')
                ?? throw new \RuntimeException('No order statuses found. Run the seeders.'),
            'total' => fake()->randomFloat(2, 10, 5000),
            'shipping_address' => fake()->address(),
        ];
    }
}
