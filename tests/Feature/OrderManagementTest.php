<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use App\Models\Category;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_customer_can_view_their_order_history(): void
    {
        $user = User::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get(route('orders.index'));

        $response->assertOk();
        $response->assertSee((string) $order->id);
    }

    public function test_customer_can_view_order_details(): void
    {
        $user = User::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);

        $product = Product::query()->firstOrFail();

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 25.00,
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'amount' => $order->total,
        ]);

        $response = $this->actingAs($user)
            ->get(route('orders.show', $order));

        $response->assertOk();
        $response->assertSee($product->name);
        $response->assertSee('25.00');
        $response->assertSee('2');
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)
            ->get(route('orders.show', $order));

        $response->assertNotFound();
    }

    public function test_guest_cannot_access_order_history(): void
    {
        $response = $this->get(route('orders.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_order_details(): void
    {
        $order = Order::factory()->create();

        $response = $this->get(route('orders.show', $order));

        $response->assertRedirect(route('login'));
    }

    public function test_pending_order_cannot_be_shipped_directly(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $pending = OrderStatus::where('status_name', 'pending')->firstOrFail();
        $shipped = OrderStatus::where('status_name', 'shipped')->firstOrFail();

        $order = Order::factory()->create([
            'status_id' => $pending->id,
        ]);

        $response = $this->actingAs($admin)->patch(
            route('admin.orders.update-status', $order),
            ['status_id' => $shipped->id]
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $pending->id,
        ]);
    }

    public function test_cash_on_delivery_order_can_be_shipped_before_payment(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $processing = OrderStatus::where('status_name', 'processing')->firstOrFail();
        $shipped = OrderStatus::where('status_name', 'shipped')->firstOrFail();
        $pendingPayment = PaymentStatus::where('status_name', 'pending')->firstOrFail();
        $cod = PaymentMethod::where('method_name', 'cash_on_delivery')->firstOrFail();

        $order = Order::factory()->create([
            'status_id' => $processing->id,
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'payment_method_id' => $cod->id,
            'status_id' => $pendingPayment->id,
            'paid_at' => null,
        ]);

        $response = $this->actingAs($admin)->patch(
            route('admin.orders.update-status', $order),
            ['status_id' => $shipped->id]
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $shipped->id,
        ]);
    }
    public function test_cash_on_delivery_order_cannot_be_delivered_before_payment(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $shipped = OrderStatus::where('status_name', 'shipped')->firstOrFail();
        $delivered = OrderStatus::where('status_name', 'delivered')->firstOrFail();
        $pendingPayment = PaymentStatus::where('status_name', 'pending')->firstOrFail();
        $cod = PaymentMethod::where('method_name', 'cash_on_delivery')->firstOrFail();

        $order = Order::factory()->create([
            'status_id' => $shipped->id,
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'payment_method_id' => $cod->id,
            'status_id' => $pendingPayment->id,
            'paid_at' => null,
        ]);

        $response = $this->actingAs($admin)->patch(
            route('admin.orders.update-status', $order),
            ['status_id' => $delivered->id]
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $shipped->id,
        ]);
    }

    public function test_cancelling_order_restores_product_stock(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $processing = OrderStatus::where('status_name', 'processing')->firstOrFail();
        $cancelled = OrderStatus::where('status_name', 'cancelled')->firstOrFail();

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $order = Order::factory()->create([
            'status_id' => $processing->id,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->actingAs($admin)->patch(
            route('admin.orders.update-status', $order),
            ['status_id' => $cancelled->id]
        )->assertSessionHasNoErrors();

        $this->assertSame(8, $product->fresh()->stock);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $cancelled->id,
        ]);
    }

    public function test_cancelling_order_cannot_restore_stock_twice(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $processing = OrderStatus::where('status_name', 'processing')->firstOrFail();
        $cancelled = OrderStatus::where('status_name', 'cancelled')->firstOrFail();

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $order = Order::factory()->create([
            'status_id' => $processing->id,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->actingAs($admin)->patch(
            route('admin.orders.update-status', $order),
            ['status_id' => $cancelled->id]
        );

        $this->assertSame(8, $product->fresh()->stock);

        // Attempt to cancel the already-cancelled order again.
        $this->patch(
            route('admin.orders.update-status', $order),
            ['status_id' => $cancelled->id]
        );

        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_cancelling_order_restores_stock_for_multiple_products(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $processing = OrderStatus::where('status_name', 'processing')->firstOrFail();
        $cancelled = OrderStatus::where('status_name', 'cancelled')->firstOrFail();

        $category = Category::factory()->create();

        $productA = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $productB = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $order = Order::factory()->create([
            'status_id' => $processing->id,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $productA->id,
            'quantity' => 2,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $productB->id,
            'quantity' => 4,
        ]);

        $this->actingAs($admin)->patch(
            route('admin.orders.update-status', $order),
            ['status_id' => $cancelled->id]
        )->assertSessionHasNoErrors();

        $this->assertSame(7, $productA->fresh()->stock);
        $this->assertSame(14, $productB->fresh()->stock);
    }

    public function test_customer_can_cancel_their_own_pending_order_and_restore_stock(): void
    {
        $user = User::factory()->create();

        $pending = OrderStatus::where('status_name', 'pending')->firstOrFail();
        $cancelled = OrderStatus::where('status_name', 'cancelled')->firstOrFail();

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 8,
        ]);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status_id' => $pending->id,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => $product->price,
        ]);

        $this->actingAs($user)
            ->patch(route('orders.cancel', $order))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $cancelled->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);
    }

    public function test_customer_cannot_cancel_another_users_order(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $pending = OrderStatus::where('status_name', 'pending')->firstOrFail();

        $order = Order::factory()->create([
            'user_id' => $owner->id,
            'status_id' => $pending->id,
        ]);

        $this->actingAs($anotherUser)
            ->patch(route('orders.cancel', $order))
            ->assertNotFound();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_id' => $pending->id,
        ]);
    }

    public function test_customer_cannot_cancel_orders_that_are_not_pending(): void
    {
        $user = User::factory()->create();

        foreach (['processing', 'shipped', 'delivered', 'cancelled'] as $statusName) {
            $status = OrderStatus::where('status_name', $statusName)->firstOrFail();

            $order = Order::factory()->create([
                'user_id' => $user->id,
                'status_id' => $status->id,
            ]);

            $this->actingAs($user)
                ->patch(route('orders.cancel', $order))
                ->assertSessionHas('error');

            $this->assertDatabaseHas('orders', [
                'id' => $order->id,
                'status_id' => $status->id,
            ]);
        }
    }

    public function test_admin_cannot_mark_cancelled_order_payment_as_paid(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $cancelled = OrderStatus::where('status_name', 'cancelled')
            ->firstOrFail();

        $pendingPayment = PaymentStatus::where('status_name', 'pending')
            ->firstOrFail();

        $order = Order::factory()->create([
            'status_id' => $cancelled->id,
        ]);

        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'status_id' => $pendingPayment->id,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-payment-status', $order))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status_id' => $pendingPayment->id,
            'paid_at' => null,
        ]);
    }

    public function test_admin_cannot_refund_an_order_that_is_not_cancelled(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $processing = OrderStatus::where('status_name', 'processing')->firstOrFail();
        $paid = PaymentStatus::where('status_name', 'paid')->firstOrFail();

        $order = Order::factory()->create([
            'status_id' => $processing->id,
        ]);

        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'status_id' => $paid->id,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.refund', $order))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status_id' => $paid->id,
        ]);
    }

    public function test_admin_cannot_refund_an_unpaid_cancelled_order(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $cancelled = OrderStatus::where('status_name', 'cancelled')->firstOrFail();
        $pending = PaymentStatus::where('status_name', 'pending')->firstOrFail();

        $order = Order::factory()->create([
            'status_id' => $cancelled->id,
        ]);

        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'status_id' => $pending->id,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.refund', $order))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status_id' => $pending->id,
        ]);
    }

    public function test_admin_can_refund_a_paid_cancelled_order_only_once(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $cancelled = OrderStatus::where('status_name', 'cancelled')->firstOrFail();
        $paid = PaymentStatus::where('status_name', 'paid')->firstOrFail();
        $refunded = PaymentStatus::where('status_name', 'refunded')->firstOrFail();

        $order = Order::factory()->create([
            'status_id' => $cancelled->id,
        ]);

        $payment = Payment::factory()->create([
            'order_id' => $order->id,
            'status_id' => $paid->id,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.refund', $order))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status_id' => $refunded->id,
        ]);

        $this->patch(route('admin.orders.refund', $order))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status_id' => $refunded->id,
        ]);
    }

    public function test_customer_cannot_restore_stock_twice_when_cancelling_order(): void
    {
        $user = User::factory()->create();

        $pending = OrderStatus::where('status_name', 'pending')->firstOrFail();

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 8,
        ]);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status_id' => $pending->id,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->patch(route('orders.cancel', $order))
            ->assertSessionHas('success');

        $this->patch(route('orders.cancel', $order))
            ->assertSessionHas('error');

        $this->assertSame(10, $product->fresh()->stock);
    }
}
