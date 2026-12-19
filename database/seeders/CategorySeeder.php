<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Desktops',
                'slug' => 'desktops',
                'description' => 'Desktops computers.',
            ],
            [
                'name' => 'Laptops',
                'slug' => 'laptops',
                'description' => 'Laptops and portable computers.',
            ],
            [
                'name' => 'Computer Components',
                'slug' => 'computer-components',
                'description' => 'Components for building and upgrading computers.',
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Electronics accessories and peripherals.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
