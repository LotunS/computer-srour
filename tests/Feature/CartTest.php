<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_adding_same_product_twice_increases_quantity(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('cart.add', $product), ['quantity' => 2]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('cart.add', $product), ['quantity' => 3])
            ->assertRedirect(route('cart.index'));

        $cart = Cart::where('user_id', $user->id)->firstOrFail();

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_inactive_product_cannot_be_added_to_cart(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 10,
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('cart.add', $product))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_guest_cannot_add_product_to_cart(): void
    {
        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->post(route('cart.add', $product))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_customer_cannot_update_or_remove_another_customers_cart_item(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $cart = Cart::factory()->create([
            'user_id' => $owner->id,
        ]);

        $item = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($otherUser)
            ->patch(route('cart.update', $item), ['quantity' => 5])
            ->assertNotFound();

        $this->actingAs($otherUser)
            ->delete(route('cart.remove', $item))
            ->assertNotFound();

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'quantity' => 2,
        ]);
    }

    public function test_customer_cannot_add_invalid_quantity_to_cart(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        foreach ([0, -1] as $quantity) {
            $this->actingAs($user)
                ->from(route('cart.index'))
                ->post(route('cart.add', $product), [
                    'quantity' => $quantity,
                ])
                ->assertRedirect(route('cart.index'))
                ->assertSessionHas('error');
        }

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_customer_cannot_exceed_stock_when_adding_same_product(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('cart.add', $product), ['quantity' => 3]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('cart.add', $product), ['quantity' => 3])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_customer_cannot_update_cart_to_invalid_quantity(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 10,
        ]);

        $cart = Cart::factory()->create(['user_id' => $user->id]);
        $item = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        foreach ([0, -1] as $quantity) {
            $this->actingAs($user)
                ->patch(route('cart.update', $item), ['quantity' => $quantity])
                ->assertRedirect()
                ->assertSessionHas('error');
        }

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'quantity' => 2,
        ]);
    }

    public function test_customer_cannot_update_cart_above_available_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 3,
        ]);

        $cart = Cart::factory()->create(['user_id' => $user->id]);
        $item = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->patch(route('cart.update', $item), ['quantity' => 4])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'quantity' => 2,
        ]);
    }

    public function test_customer_cannot_add_quantity_above_stock_on_first_attempt(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('cart.add', $product), [
                'quantity' => 6,
            ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_customer_cannot_increase_quantity_of_inactive_cart_product(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'category_id' => Category::firstOrFail()->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        $cart = Cart::factory()->create([
            'user_id' => $user->id,
        ]);

        $item = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $product->update(['is_active' => false]);

        $this->actingAs($user)
            ->patch(route('cart.update', $item), [
                'quantity' => 3,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'quantity' => 2,
        ]);
    }
}
