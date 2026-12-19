<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Setting;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_low_stock_products(): void
    {
        Setting::create([
            'key' => 'low_stock_threshold',
            'value' => '5',
        ]);

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create();

        Product::factory()->create([
            'name' => 'Low Stock Product',
            'category_id' => $category->id,
            'stock' => 3,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventory.low-stock'))
            ->assertOk()
            ->assertSee('Low Stock Product')
            ->assertSee($category->name)
            ->assertSee('Products at or below this stock level are considered low stock.');
    }

    public function test_only_products_at_or_below_threshold_are_displayed(): void
    {
        Setting::create([
            'key' => 'low_stock_threshold',
            'value' => '5',
        ]);

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create();

        Product::factory()->create([
            'name' => 'Below Threshold',
            'category_id' => $category->id,
            'stock' => 2,
        ]);

        Product::factory()->create([
            'name' => 'At Threshold',
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        Product::factory()->create([
            'name' => 'Above Threshold',
            'category_id' => $category->id,
            'stock' => 6,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventory.low-stock'))
            ->assertOk()
            ->assertSee('Below Threshold')
            ->assertSee('At Threshold')
            ->assertDontSee('Above Threshold');
    }

    public function test_low_stock_products_are_ordered_by_stock_ascending(): void
    {
        Setting::create([
            'key' => 'low_stock_threshold',
            'value' => '5',
        ]);

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create();

        Product::factory()->create([
            'name' => 'Three Units',
            'category_id' => $category->id,
            'stock' => 3,
        ]);

        Product::factory()->create([
            'name' => 'One Unit',
            'category_id' => $category->id,
            'stock' => 1,
        ]);

        Product::factory()->create([
            'name' => 'Two Units',
            'category_id' => $category->id,
            'stock' => 2,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventory.low-stock'))
            ->assertOk()
            ->assertViewHas('products', function ($products) {
                return $products->pluck('name')->all() === [
                    'One Unit',
                    'Two Units',
                    'Three Units',
                ];
            });
    }

    public function test_guest_cannot_access_low_stock_page(): void
    {
        $this->get(route('admin.inventory.low-stock'))
            ->assertRedirect(route('login'));
    }

    public function test_regular_customer_cannot_access_low_stock_page(): void
    {
        $customer = User::factory()->create([
            'is_admin' => false,
        ]);

        $this->actingAs($customer)
            ->get(route('admin.inventory.low-stock'))
            ->assertForbidden();
    }

    public function test_admin_can_update_and_persist_low_stock_threshold(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create();

        Product::factory()->create([
            'name' => 'Low Stock Product',
            'category_id' => $category->id,
            'stock' => 8,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.inventory.threshold.update'), [
                'threshold' => 10,
            ])
            ->assertRedirect(route('admin.inventory.low-stock'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('settings', [
            'key' => 'low_stock_threshold',
            'value' => '10',
        ]);

        $this->get(route('admin.inventory.low-stock'))
            ->assertOk()
            ->assertSee('Low Stock Product');
    }
}
