<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockAdjustmentTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(int $stock = 10): Product
    {
        $category = Category::factory()->create();

        return Product::factory()->create([
            'category_id' => $category->id,
            'stock' => $stock,
        ]);
    }

    public function test_admin_can_increase_product_stock(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct(10);

        $response = $this->actingAs($admin)->post(
            route('admin.products.stock-adjustments.store', $product),
            [
                'quantity' => 5,
                'reason' => 'New shipment',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 15,
        ]);

        $this->assertDatabaseHas('stock_adjustments', [
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'quantity' => 5,
            'previous_stock' => 10,
            'new_stock' => 15,
            'reason' => 'New shipment',
        ]);
    }

    public function test_admin_can_decrease_product_stock(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct(10);

        $this->actingAs($admin)->post(
            route('admin.products.stock-adjustments.store', $product),
            [
                'quantity' => -3,
                'reason' => 'Damaged inventory',
            ]
        )->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 7,
        ]);

        $this->assertDatabaseHas('stock_adjustments', [
            'product_id' => $product->id,
            'quantity' => -3,
            'previous_stock' => 10,
            'new_stock' => 7,
        ]);
    }

    public function test_adjustment_cannot_make_stock_negative(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct(5);

        $response = $this->actingAs($admin)->post(
            route('admin.products.stock-adjustments.store', $product),
            [
                'quantity' => -10,
                'reason' => 'Invalid adjustment',
            ]
        );

        $response->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 5,
        ]);

        $this->assertDatabaseCount('stock_adjustments', 0);
    }

    public function test_adjustment_rejects_zero_quantity(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct();

        $response = $this->actingAs($admin)->post(
            route('admin.products.stock-adjustments.store', $product),
            [
                'quantity' => 0,
                'reason' => 'No change',
            ]
        );

        $response->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('stock_adjustments', 0);
    }

    public function test_adjustment_requires_a_reason(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct();

        $response = $this->actingAs($admin)->post(
            route('admin.products.stock-adjustments.store', $product),
            [
                'quantity' => 5,
                'reason' => '',
            ]
        );

        $response->assertSessionHasErrors('reason');
        $this->assertDatabaseCount('stock_adjustments', 0);
    }

    public function test_non_admin_cannot_adjust_stock(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $product = $this->createProduct();

        $this->actingAs($user)->post(
            route('admin.products.stock-adjustments.store', $product),
            [
                'quantity' => 5,
                'reason' => 'Unauthorized adjustment',
            ]
        )->assertForbidden();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseCount('stock_adjustments', 0);
    }

    public function test_guest_cannot_adjust_stock(): void
    {
        $product = $this->createProduct();

        $this->post(
            route('admin.products.stock-adjustments.store', $product),
            [
                'quantity' => 5,
                'reason' => 'Unauthorized adjustment',
            ]
        )->assertRedirect(route('login'));
    }

    public function test_admin_can_view_stock_adjustment_history(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct();

        StockAdjustment::factory()->create([
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'quantity' => 5,
            'previous_stock' => 10,
            'new_stock' => 15,
        ]);

        $response = $this->actingAs($admin)->get(
            route('admin.products.stock-adjustments.index', $product)
        );

        $response->assertOk();
        $response->assertSee($product->name);
        $response->assertSee('15');
        $response->assertSee($admin->name);
    }

    public function test_multiple_adjustments_record_correct_stock_history(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct(10);

        $this->actingAs($admin)->post(
            route('admin.products.stock-adjustments.store', $product),
            ['quantity' => 5, 'reason' => 'New shipment']
        );

        $this->post(
            route('admin.products.stock-adjustments.store', $product),
            ['quantity' => -3, 'reason' => 'Damaged inventory']
        );

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 12,
        ]);

        $this->assertDatabaseHas('stock_adjustments', [
            'product_id' => $product->id,
            'quantity' => 5,
            'previous_stock' => 10,
            'new_stock' => 15,
        ]);

        $this->assertDatabaseHas('stock_adjustments', [
            'product_id' => $product->id,
            'quantity' => -3,
            'previous_stock' => 15,
            'new_stock' => 12,
        ]);
    }

    public function test_adjustment_rejects_non_integer_quantity(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct(10);

        $this->actingAs($admin)
            ->post(route('admin.products.stock-adjustments.store', $product), [
                'quantity' => '2.5',
                'reason' => 'Invalid quantity',
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseCount('stock_adjustments', 0);
    }

    public function test_adjustment_rejects_reason_longer_than_500_characters(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->createProduct(10);

        $this->actingAs($admin)
            ->post(route('admin.products.stock-adjustments.store', $product), [
                'quantity' => 5,
                'reason' => str_repeat('a', 501),
            ])
            ->assertSessionHasErrors('reason');

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseCount('stock_adjustments', 0);
    }
}
