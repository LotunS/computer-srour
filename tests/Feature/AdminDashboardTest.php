<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Total Products')
            ->assertSee('Low Stock Products')
            ->assertSee('Recent Stock Adjustments');
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()->create([
            'is_admin' => false,
        ]);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_dashboard_displays_correct_product_counts(): void
    {
        \App\Models\Setting::create([
            'key' => 'low_stock_threshold',
            'value' => '5',
        ]);

        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $category = Category::factory()->create();

        Product::factory()->count(2)->create([
            'category_id' => $category->id,
            'stock' => 3,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalProducts', 3)
            ->assertViewHas('lowStockCount', 2);
    }

    public function test_dashboard_displays_recent_stock_adjustments(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Dashboard Test Product',
        ]);

        StockAdjustment::factory()->create([
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'quantity' => 5,
            'reason' => 'Restocking',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Test Product')
            ->assertSee('+5')
            ->assertSee($admin->name);
    }

    public function test_dashboard_uses_saved_low_stock_threshold(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        \App\Models\Setting::create([
            'key' => 'low_stock_threshold',
            'value' => '10',
        ]);

        $category = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 8,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 15,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('lowStockCount', 1);
    }
}
