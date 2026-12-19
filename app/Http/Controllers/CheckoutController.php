<?php

namespace App\Http\Controllers;


use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cart = Cart::where('user_id', $request->user()->id)
            ->with('items.product')
            ->first();

        if ($cart === null || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $total = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('checkout.index', compact('cart', 'total'));
    }



    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => [
                'required',
                'in:cash_on_delivery,pay_at_shop',
            ],
        ]);

        $order = DB::transaction(function () use ($request, $validated) {
            $cart = Cart::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                return null;
            }

            $cart->load('items.product');

            if ($cart->items->isEmpty()) {
                return null;
            }

            $productIds = $cart->items->pluck('product_id')->unique();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                if (!$product || !$product->is_active) {
                    abort(422, 'One or more products are no longer available.');
                }

                if ($item->quantity > $product->stock) {
                    abort(422, 'Insufficient stock for one or more products.');
                }
            }

            $total = $cart->items->sum(function ($item) use ($products) {
                return $products->get($item->product_id)->price * $item->quantity;
            });

            $orderStatus = OrderStatus::where('status_name', 'pending')
                ->firstOrFail();

            $paymentStatus = PaymentStatus::where('status_name', 'pending')
                ->firstOrFail();

            $paymentMethod = PaymentMethod::where(
                'method_name',
                $validated['payment_method']
            )->firstOrFail();

            $order = Order::create([
                'user_id' => $request->user()->id,
                'status_id' => $orderStatus->id,
                'total' => $total,
                'shipping_address' => $validated['shipping_address'],
            ]);

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->price,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method_id' => $paymentMethod->id,
                'status_id' => $paymentStatus->id,
                'amount' => $total,
            ]);

            $cart->items()->delete();

            return $order;
        });

        if (!$order) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order placed successfully.');
    }
}
