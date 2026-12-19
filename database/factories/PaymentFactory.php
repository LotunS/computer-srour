<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'payment_method_id' => PaymentMethod::query()->value('id')
                ?? throw new \RuntimeException('No payment methods found. Run the seeders.'),
            'status_id' => PaymentStatus::query()->value('id')
                ?? throw new \RuntimeException('No payment statuses found. Run the seeders.'),
            'amount' => fake()->randomFloat(2, 10, 5000),
            'transaction_id' => null,
            'paid_at' => null,
        ];
    }
}
