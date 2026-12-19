<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            'credit_card' => 'Credit Card',
            'debit_card' => 'Debit Card',
            'cash_on_delivery' => 'Cash on Delivery',
            'pay_at_shop' => 'Pay at Shop',
        ];

        foreach ($methods as $methodName => $displayName) {
            PaymentMethod::updateOrCreate(
                ['method_name' => $methodName]
            );
        }
    }
}
