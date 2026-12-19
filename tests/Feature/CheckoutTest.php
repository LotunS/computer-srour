<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;
use App\Models\CartItem;
use App\Models\OrderStatus;
use App\Models\PaymentStatus;
use App\Models\PaymentMethod;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }


    public function test_customer_can_checkout_successfully(): void
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
            'price' => 100,
            'is_active' => true,
        ]);

        $cart = Cart::create([
            'user_id' => $user->id,
        ]);

        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post(
            route('checkout.store'),
            [
                'shipping_address' => 'Test shipping address',
                'payment_method' => 'cash_on_delivery',
            ]
        );

        $response->assertRedirect(route('orders.show', Order::where('user_id', $user->id)->firstOrFail()));

        $this->assertDatabaseCount('orders', 1);

        $order = Order::where('user_id', $user->id)->firstOrFail();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $user->id,
            'total' => 200,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 100,
        ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'amount' => 200,
        ]);

        $pendingPaymentStatus = PaymentStatus::where(
            'status_name',
            'pending'
        )->firstOrFail();

        $pendingOrderStatus = OrderStatus::where(
            'status_name',
            'pending'
        )->firstOrFail();

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'status_id' => $pendingPaymentStatus->id,
            'transaction_id' => null,
            'paid_at' => null,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $pendingOrderStatus->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_checkout_requires_a_shipping_address(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            route('checkout.store'),
            [
                'shipping_address' => '',
                'payment_method' => 'cash_on_delivery',
            ]
        );

        $response->assertSessionHasErrors('shipping_address');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_checkout_rejects_an_invalid_payment_method(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            route('checkout.store'),
            [
                'shipping_address' => 'Test shipping address',
                'payment_method' => 'invalid_method',
            ]
        );

        $response->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_checkout_rejects_insufficient_stock_without_creating_an_order(): void
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 1,
            'price' => 100,
            'is_active' => true,
        ]);

        $cart = Cart::create([
            'user_id' => $user->id,
        ]);

        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post(
            route('checkout.store'),
            [
                'shipping_address' => 'Test shipping address',
                'payment_method' => 'cash_on_delivery',
            ]
        );

        $response->assertStatus(422);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('payments', 0);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 1,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_customer_cannot_checkout_with_an_empty_cart(): void
    {
        $user = User::factory()->create();

        Cart::create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->post(
            route('checkout.store'),
            [
                'shipping_address' => 'Test shipping address',
                'payment_method' => 'cash_on_delivery',
            ]
        );

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error', 'Your cart is empty.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_checkout_rejects_inactive_products_and_preserves_cart(): void
    {
        $user = User::factory()->create();
        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
            'stock' => 10,
        ]);

        $cart = Cart::factory()->create([
            'user_id' => $user->id,
        ]);

        $cartItem = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address' => '123 Test Street',
            'payment_method' => 'cash_on_delivery',
        ]);

        $response->assertStatus(422);

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);
    }

    public function test_checkout_rejects_shipping_address_over_1000_characters(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address' => str_repeat('A', 1001),
            'payment_method' => 'cash_on_delivery',
        ])->assertSessionHasErrors('shipping_address');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('payments', 0);
    }
}
