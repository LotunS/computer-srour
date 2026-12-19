<?php

namespace Database\Seeders;

use App\Models\PaymentStatus;
use Illuminate\Database\Seeder;

class PaymentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            'pending',
            'paid',
            'failed',
            'refunded',
        ];

        foreach ($statuses as $status) {
            PaymentStatus::create([
                'status_name' => $status,
            ]);
        }
    }
}
