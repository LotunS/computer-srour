<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\OrderStatus;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('status')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load([
            'status',
            'items.product',
            'payment.paymentMethod',
            'payment.status',
        ]);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        $cancelled = DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('status')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedOrder->user_id === (int) request()->user()->id,
                404
            );

            if ($lockedOrder->status->status_name !== 'pending') {
                return false;
            }

            $items = $lockedOrder->items()
                ->orderBy('product_id')
                ->get();

            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $product->increment('stock', $item->quantity);
            }

            $cancelledStatus = OrderStatus::where(
                'status_name',
                'cancelled'
            )->firstOrFail();

            $lockedOrder->update([
                'status_id' => $cancelledStatus->id,
            ]);

            return true;
        });

        if (! $cancelled) {
            return back()->with(
                'error',
                'Only pending orders can be cancelled.'
            );
        }

        return back()->with(
            'success',
            'Order cancelled successfully.'
        );
    }
}
