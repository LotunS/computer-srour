<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\PaymentStatus;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\User;


class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'status_id' => ['nullable', 'integer', 'exists:order_statuses,id'],
        ]);

        $selectedUserId = $validated['user_id'] ?? null;
        $selectedStatusId = $validated['status_id'] ?? null;

        $customers = User::whereHas('orders')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $statuses = OrderStatus::orderBy('id')->get();

        $orders = Order::with([
            'user',
            'status',
            'payment.status',
        ])
            ->when(
                $selectedUserId,
                fn($query) =>
                $query->where('user_id', $selectedUserId)
            )
            ->when(
                $selectedStatusId,
                fn($query) =>
                $query->where('status_id', $selectedStatusId)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact(
            'orders',
            'customers',
            'statuses',
            'selectedUserId',
            'selectedStatusId'
        ));
    }

    public function show(Order $order): View
    {
        $order->load([
            'user',
            'status',
            'items.product',
            'payment.paymentMethod',
            'payment.status',
        ]);

        $statuses = OrderStatus::orderBy('id')->get();

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(
        Request $request,
        Order $order
    ): RedirectResponse {
        $validated = $request->validate([
            'status_id' => ['required', 'exists:order_statuses,id'],
        ]);

        $currentStatus = $order->status->status_name;

        $newStatus = OrderStatus::findOrFail(
            $validated['status_id']
        )->status_name;

        $allowedTransitions = [
            'pending' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            'delivered' => [],
            'cancelled' => [],
        ];

        if (!in_array(
            $newStatus,
            $allowedTransitions[$currentStatus] ?? [],
            true
        )) {
            return back()->with(
                'error',
                "Cannot change order status from {$currentStatus} to {$newStatus}."
            );
        }

        $isCashOnDelivery =
            $order->payment?->paymentMethod?->method_name === 'cash_on_delivery';

        if (
            in_array($newStatus, ['shipped', 'delivered'], true)
            && !$isCashOnDelivery
            && $order->payment?->status->status_name !== 'paid'
        ) {
            return back()->with(
                'error',
                'An order cannot be shipped or delivered until payment is received.'
            );
        }

        if (
            $newStatus === 'delivered'
            && $isCashOnDelivery
            && $order->payment?->status->status_name !== 'paid'
        ) {
            return back()->with(
                'error',
                'Mark the cash payment as received before marking the order as delivered.'
            );
        }

        DB::transaction(function () use ($order, $validated, $newStatus, $currentStatus) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Recheck the status in case another admin changed the order.
            if ($lockedOrder->status->status_name !== $currentStatus) {
                abort(409, 'The order status has changed. Refresh and try again.');
            }

            if ($newStatus === 'cancelled' && $currentStatus !== 'cancelled') {
                $items = $lockedOrder->items;

                $productIds = $items->pluck('product_id')->unique()->sort()->values();

                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $product = $products->get($item->product_id);

                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->update([
                'status_id' => $validated['status_id'],
            ]);
        });

        return back()->with('success', 'Order status updated.');
    }

    public function markPaymentAsPaid(Order $order): RedirectResponse
    {
        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status->status_name === 'cancelled') {
                return false;
            }

            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status->status_name !== 'pending') {
                return false;
            }

            $paidStatus = PaymentStatus::where(
                'status_name',
                'paid'
            )->firstOrFail();

            $payment->update([
                'status_id' => $paidStatus->id,
                'paid_at' => now(),
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'This payment cannot be marked as paid.'
            );
        }

        return back()->with('success', 'Payment marked as paid.');
    }

    public function markPaymentAsRefunded(Order $order): RedirectResponse
    {
        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status->status_name !== 'cancelled') {
                return false;
            }

            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status->status_name !== 'paid') {
                return false;
            }

            $refundedStatus = PaymentStatus::where(
                'status_name',
                'refunded'
            )->firstOrFail();

            $payment->update([
                'status_id' => $refundedStatus->id,
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'This payment cannot be refunded.'
            );
        }

        return back()->with(
            'success',
            'Payment recorded as refunded.'
        );
    }
}
