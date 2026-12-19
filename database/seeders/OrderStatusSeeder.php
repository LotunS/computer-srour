<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderStatus;

class OrderStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            'pending',
            'processing',
            'shipped',
            'delivered',
            'cancelled',
        ];

        foreach ($statuses as $status) {
            OrderStatus::create([
                'status_name' => $status,
            ]);
        }
    }
}
