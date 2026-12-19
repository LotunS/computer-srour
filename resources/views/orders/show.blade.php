<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Page Header --}}
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">COMPUTER SROUR</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Order #{{ $order->id }}
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Review your order details and payment information.
                </p>
            </div>
        </section>

        {{-- Order Content --}}
        <div class="store-section py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- Order Items --}}
                    <div class="lg:col-span-2">
                        <div class="store-card rounded-2xl overflow-hidden">

                            <div class="p-6 sm:p-8 border-b border-[var(--color-border)]">
                                <h2 class="text-xl font-semibold text-white">
                                    Order Items
                                </h2>

                                <p class="text-sm text-[var(--color-light-text)] mt-1">
                                    {{ $order->items->count() }} products in this order
                                </p>
                            </div>

                            @foreach ($order->items as $item)
                                <div class="p-6 sm:px-8 border-b border-[var(--color-border)] last:border-b-0">
                                    <div class="flex justify-between items-center gap-4">

                                        <div class="min-w-0">
                                            <h3 class="font-semibold text-white">
                                                {{ $item->product->name }}
                                            </h3>

                                            <p class="text-sm text-[var(--color-light-text)] mt-2">
                                                Quantity: {{ $item->quantity }}
                                            </p>

                                            <p class="text-sm text-[var(--color-light-text)] mt-1">
                                                ${{ number_format($item->unit_price, 2) }} each
                                            </p>
                                        </div>

                                        <p class="font-semibold text-[var(--color-accent-light)] whitespace-nowrap">
                                            ${{ number_format($item->unit_price * $item->quantity, 2) }}
                                        </p>

                                    </div>
                                </div>
                            @endforeach

                            <div class="p-6 sm:px-8 bg-[var(--color-card-hover)] flex justify-between items-center">
                                <span class="font-medium text-[var(--color-light-text)]">
                                    Order Total
                                </span>

                                <span class="text-xl font-bold text-white">
                                    ${{ number_format($order->total, 2) }}
                                </span>
                            </div>

                        </div>
                    </div>

                    {{-- Order Information --}}
                    <div>
                        <div class="store-card rounded-2xl p-6 sm:p-8">

                            <h2 class="text-xl font-semibold text-white">
                                Order Information
                            </h2>

                            <div class="mt-6 space-y-5">

                                {{-- Order Status --}}
                                <div>
                                    <span class="store-label-light">
                                        Order Status
                                    </span>

                                    <p class="font-semibold text-[var(--color-accent-light)] mt-1">
                                        {{ ucfirst($order->status->status_name) }}
                                    </p>
                                </div>

                                {{-- Cancel Order --}}
                                @if ($order->status->status_name === 'pending')
                                    <form
                                        action="{{ route('orders.cancel', $order) }}"
                                        method="POST"
                                        class="pt-2"
                                        x-data
                                        @submit.prevent="
                                            Swal.fire({
                                                title: 'Cancel this order?',
                                                text: 'This action cannot be undone.',
                                                icon: 'warning',
                                                confirmButtonColor: '#dc2626',
                                                cancelButtonColor: '#6b7280',
                                                showCancelButton: true,
                                                confirmButtonText: 'Yes, cancel order',
                                                cancelButtonText: 'Keep order'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    $el.submit();
                                                }
                                            })
                                        "
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="w-full px-4 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition"
                                        >
                                            Cancel Order
                                        </button>
                                    </form>
                                @endif

                                {{-- Payment Status --}}
                                <div>
                                    <span class="store-label-light">
                                        Payment Status
                                    </span>

                                    <p class="font-medium text-white mt-1">
                                        {{ ucfirst($order->payment->status->status_name) }}
                                    </p>

                                    @if ($order->payment->status->status_name === 'pending')
                                        <p class="text-sm text-[var(--color-light-text)] mt-1">
                                            Payment has not yet been received.
                                        </p>
                                    @elseif ($order->payment->status->status_name === 'paid')
                                        <p class="text-sm text-[var(--color-accent-light)] mt-1">
                                            Payment received.
                                        </p>
                                    @elseif ($order->payment->status->status_name === 'refunded')
                                        <p class="text-sm text-[var(--color-light-text)] mt-1">
                                            Payment refunded.
                                        </p>
                                    @endif
                                </div>

                                {{-- Payment Method --}}
                                <div>
                                    <span class="store-label-light">
                                        Payment Method
                                    </span>

                                    <p class="font-medium text-white mt-1">
                                        {{ ucwords(str_replace('_', ' ', $order->payment->paymentMethod->method_name)) }}
                                    </p>
                                </div>

                                {{-- Shipping Address --}}
                                <div>
                                    <span class="store-label-light">
                                        Shipping Address
                                    </span>

                                    <p class="font-medium text-white mt-1 break-words">
                                        {{ $order->shipping_address }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                {{-- Back to Orders --}}
                <a
                    href="{{ route('orders.index') }}"
                    class="inline-flex items-center gap-2 mt-8 text-sm text-[var(--color-accent)] hover:text-[var(--color-accent-hover)] transition"
                >
                    <span aria-hidden="true">&larr;</span>
                    Back to Orders
                </a>

            </div>
        </div>

    </div>
</x-app-layout>