<?php

namespace Database\Seeders;

use App\Models\PaymentProvider;
use Illuminate\Database\Seeder;

class PaymentProviderSeeder extends Seeder
{
    public function run(): void
    {
        PaymentProvider::updateOrCreate(
            ['name' => 'areeba'],
            ['display_name' => 'Areeba', 'is_active' => true]
        );

        PaymentProvider::updateOrCreate(
            ['name' => 'whish'],
            ['display_name' => 'Whish', 'is_active' => true]
        );
    }
}
