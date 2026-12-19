<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Payment;
use App\Models\PaymentStatus;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_cannot_access_checkout(): void
    {
        $response = $this->get(route('checkout.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $status = OrderStatus::where('status_name', 'pending')
            ->firstOrFail();

        $order = Order::create([
            'user_id' => $owner->id,
            'status_id' => $status->id,
            'total' => 100,
            'shipping_address' => 'Test address',
        ]);

        $response = $this->actingAs($otherUser)
            ->get(route('orders.show', $order));

        $this->assertContains($response->getStatusCode(), [403, 404]);
    }

    public function test_customer_cannot_update_another_customers_cart_item(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        $cart = Cart::create([
            'user_id' => $owner->id,
        ]);

        $item = $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($otherUser)->patch(
            route('cart.update', $item),
            ['quantity' => 5]
        );

        $this->assertContains($response->getStatusCode(), [403, 404]);

        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'cart_id' => $cart->id,
            'quantity' => 1,
        ]);
    }

    public function test_regular_customer_cannot_access_admin_orders(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('admin.orders.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_access_admin_orders(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $response = $this->actingAs($admin)
            ->get(route('admin.orders.index'));

        $response->assertOk();
    }

    public function test_admin_can_update_order_status(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $customer = User::factory()->create();

        $pending = OrderStatus::where('status_name', 'pending')->firstOrFail();
        $processing = OrderStatus::where('status_name', 'processing')->firstOrFail();

        $order = Order::create([
            'user_id' => $customer->id,
            'status_id' => $pending->id,
            'total' => 100,
            'shipping_address' => 'Test address',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.update-status', $order), [
                'status_id' => $processing->id,
            ]);

        $response->assertRedirect(route('admin.orders.show', $order));
        $response->assertSessionHas('success', 'Order status updated.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $processing->id,
        ]);
    }

    public function test_regular_customer_cannot_update_order_status(): void
    {
        $customer = User::factory()->create();
        $owner = User::factory()->create();

        $pending = OrderStatus::where('status_name', 'pending')->firstOrFail();
        $processing = OrderStatus::where('status_name', 'processing')->firstOrFail();

        $order = Order::create([
            'user_id' => $owner->id,
            'status_id' => $pending->id,
            'total' => 100,
            'shipping_address' => 'Test address',
        ]);

        $response = $this->actingAs($customer)
            ->patch(route('admin.orders.update-status', $order), [
                'status_id' => $processing->id,
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $pending->id,
        ]);
    }

    public function test_admin_cannot_update_order_to_an_invalid_status(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $customer = User::factory()->create();

        $pending = OrderStatus::where('status_name', 'pending')->firstOrFail();

        $order = Order::create([
            'user_id' => $customer->id,
            'status_id' => $pending->id,
            'total' => 100,
            'shipping_address' => 'Test address',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.update-status', $order), [
                'status_id' => 999999,
            ]);

        $response->assertRedirect(route('admin.orders.show', $order));
        $response->assertSessionHasErrors('status_id');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $pending->id,
        ]);
    }

    public function test_regular_customer_cannot_manage_products(): void
    {
        $customer = User::factory()->create();

        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $this->actingAs($customer);

        $this->post(route('admin.products.store'), [
            'name' => 'Unauthorized Product',
            'slug' => 'unauthorized-product',
            'description' => 'Test description',
            'price' => 100,
            'stock' => 10,
            'category_id' => $category->id,
            'is_active' => true,
        ])->assertForbidden();

        $this->put(route('admin.products.update', $product), [
            'name' => 'Modified Product',
            'slug' => 'modified-product',
            'description' => 'Modified description',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category->id,
            'is_active' => true,
        ])->assertForbidden();

        $this->delete(route('admin.products.destroy', $product))
            ->assertForbidden();

        $this->assertDatabaseMissing('products', [
            'slug' => 'unauthorized-product',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $product->name,
        ]);
    }

    public function test_regular_customer_cannot_manage_categories(): void
    {
        $customer = User::factory()->create();

        $category = Category::firstOrFail();

        $this->actingAs($customer);

        $this->post(route('admin.categories.store'), [
            'name' => 'Unauthorized Category',
            'slug' => 'unauthorized-category',
        ])->assertForbidden();

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Modified Category',
            'slug' => 'modified-category',
        ])->assertForbidden();

        $this->delete(route('admin.categories.destroy', $category))
            ->assertForbidden();

        $this->assertDatabaseMissing('categories', [
            'slug' => 'unauthorized-category',
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);
    }

    public function test_guest_cannot_access_admin_orders(): void
    {
        $this->get(route('admin.orders.index'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_admin_products(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_admin_categories(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('login'));
    }

    public function test_regular_customer_cannot_view_admin_product_and_category_pages(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer);

        $this->get(route('admin.products.index'))->assertForbidden();

        $this->get(route('admin.categories.index'))->assertForbidden();
    }

    public function test_regular_customer_cannot_view_admin_order_details(): void
    {
        $customer = User::factory()->create();
        $owner = User::factory()->create();

        $status = OrderStatus::where('status_name', 'pending')->firstOrFail();

        $order = Order::create([
            'user_id' => $owner->id,
            'status_id' => $status->id,
            'total' => 100,
            'shipping_address' => 'Test address',
        ]);

        $this->actingAs($customer)
            ->get(route('admin.orders.show', $order))
            ->assertForbidden();
    }

    public function test_admin_can_mark_pending_payment_as_paid(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $order = Order::factory()->create();
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'status_id' => PaymentStatus::where('status_name', 'pending')->firstOrFail()->id,
            'paid_at' => null,
        ]);

        $response = $this->actingAs($admin)->patch(
            route('admin.orders.update-payment-status', $order)
        );

        $response->assertRedirect();

        $payment->refresh();

        $this->assertSame(
            'paid',
            $payment->status()->firstOrFail()->status_name
        );
        $this->assertNotNull($payment->paid_at);
    }

    public function test_customer_cannot_mark_payment_as_paid(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $order = Order::factory()->create();
        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'status_id' => PaymentStatus::where('status_name', 'pending')->firstOrFail()->id,
            'paid_at' => null,
        ]);

        $response = $this->actingAs($customer)->patch(
            route('admin.orders.update-payment-status', $order)
        );

        $response->assertForbidden();

        $this->assertSame(
            'pending',
            $payment->fresh()->status()->firstOrFail()->status_name
        );
        $this->assertNull($payment->fresh()->paid_at);
    }
}
