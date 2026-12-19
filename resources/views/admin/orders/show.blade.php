<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">ADMINISTRATION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Order #{{ $order->id }}
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Review order details, payment, and fulfillment.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            @if ($errors->any())
                <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-red-300">
                    <p class="font-semibold">Unable to update order:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Order Items --}}
                <div class="space-y-6 lg:col-span-2">

                    <section class="admin-card overflow-hidden">
                        <div class="border-b border-[var(--color-border)] px-6 py-5">
                            <h2 class="text-lg font-semibold text-[var(--color-light-text)]">
                                Order Items
                            </h2>
                        </div>

                        @foreach ($order->items as $item)
                            <div class="flex items-center justify-between gap-4 border-b border-[var(--color-border)] p-6 last:border-b-0">
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-[var(--color-light-text)]">
                                        {{ $item->product->name }}
                                    </h3>

                                    <p class="mt-1 text-sm text-[var(--color-light-text)]">
                                        Quantity: {{ $item->quantity }}
                                    </p>

                                    <p class="mt-1 text-sm store-muted">
                                        ${{ number_format($item->unit_price, 2) }} each
                                    </p>
                                </div>

                                <p class="shrink-0 font-semibold text-[var(--color-light-text)]">
                                    ${{ number_format($item->unit_price * $item->quantity, 2) }}
                                </p>
                            </div>
                        @endforeach

                        <div class="flex items-center justify-between border-t border-[var(--color-border)] bg-[var(--color-charcoal)] px-6 py-5">
                            <span class="font-medium text-[var(--color-light-text)]">
                                Order Total
                            </span>

                            <span class="text-xl font-bold text-white">
                                ${{ number_format($order->total, 2) }}
                            </span>
                        </div>
                    </section>

                    {{-- Customer Information --}}
                    <section class="admin-card p-6">
                        <h2 class="text-lg font-semibold text-[var(--color-light-text)]">
                            Customer Information
                        </h2>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <div>
                                <p class="admin-muted text-sm">Customer</p>
                                <p class="mt-1 font-medium text-[var(--color-light-text)]">
                                    {{ $order->user->name }}
                                </p>
                            </div>

                            <div>
                                <p class="admin-muted text-sm">Email</p>
                                <p class="mt-1 break-all font-medium text-[var(--color-light-text)]">
                                    {{ $order->user->email }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="admin-muted text-sm">Shipping Address</p>
                                <p class="mt-1 whitespace-pre-line font-medium text-[var(--color-light-text)]">
                                    {{ $order->shipping_address }}
                                </p>
                            </div>
                        </div>
                    </section>

                </div>

                {{-- Order Management --}}
                <div class="space-y-6">

                    <section class="admin-card p-6">
                        <h2 class="text-lg font-semibold text-[var(--color-light-text)]">
                            Order Management
                        </h2>

                        <div class="mt-6 space-y-6">

                            {{-- Payment Information --}}
                            <div>
                                <p class="admin-muted text-sm">Payment Method</p>
                                <p class="mt-1 font-medium text-[var(--color-light-text)]">
                                    {{ ucwords(str_replace('_', ' ', $order->payment->paymentMethod->method_name)) }}
                                </p>
                            </div>

                            <div>
                                <p class="admin-muted text-sm">Payment Status</p>
                                <p class="mt-1 font-medium text-[var(--color-light-text)]">
                                    {{ ucfirst($order->payment->status->status_name) }}
                                </p>

                                @if ($order->payment->status->status_name === 'pending')
                                    <form
                                        action="{{ route('admin.orders.update-payment-status', $order) }}"
                                        method="POST"
                                        class="mt-3">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="store-btn w-full px-4 py-3 text-sm font-semibold">
                                            Mark as Paid
                                        </button>
                                    </form>
                                @endif

                                @if (
                                    $order->status->status_name === 'cancelled'
                                    && $order->payment->status->status_name === 'paid'
                                )
                                    <form
                                        action="{{ route('admin.orders.refund', $order) }}"
                                        method="POST"
                                        class="mt-3">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="w-full rounded-lg bg-red-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-600">
                                            Record Refund
                                        </button>
                                    </form>
                                @endif
                            </div>

                            {{-- Order Status --}}
                            <div class="border-t border-[var(--color-border)] pt-5">
                                <form
                                    action="{{ route('admin.orders.update-status', $order) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <label for="status_id"
                                        class="store-label mb-2 block text-sm font-medium">
                                        Order Status
                                    </label>

                                    <select
                                        id="status_id"
                                        name="status_id"
                                        class="store-input w-full">
                                        @foreach ($statuses as $status)
                                            <option
                                                value="{{ $status->id }}"
                                                @selected($status->id === $order->status_id)>
                                                {{ ucfirst($status->status_name) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit"
                                        class="store-btn mt-3 w-full px-4 py-3 text-sm font-semibold">
                                        Update Status
                                    </button>
                                </form>
                            </div>

                        </div>
                    </section>

                    <a href="{{ route('admin.orders.index') }}"
                        class="inline-flex items-center text-sm font-medium text-[var(--color-text)] transition hover:text-[var(--color-accent-hover)]">
                        ← Back to Orders
                    </a>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>