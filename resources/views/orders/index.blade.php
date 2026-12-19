<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Page Header --}}
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">COMPUTER SROUR</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    My Orders
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    View and track your previous purchases.
                </p>
            </div>
        </section>

        {{-- Orders Content --}}
        <div class="store-section py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                @if ($orders->isEmpty())
                    <div class="store-card rounded-2xl p-8 text-center">
                        <h2 class="text-xl font-semibold text-white">
                            No Orders Yet
                        </h2>

                        <p class="text-[var(--color-light-text)] mt-2">
                            You haven't placed any orders yet.
                        </p>

                        <a
                            href="{{ route('products.index') }}"
                            class="store-btn inline-flex justify-center mt-6 px-6 py-3 rounded-lg"
                        >
                            Browse Products
                        </a>
                    </div>
                @else
                    <div class="space-y-5">

                        @foreach ($orders as $order)
                            <div class="store-card rounded-2xl p-6 sm:p-8">
                                <div class="flex flex-col sm:flex-row justify-between gap-5">

                                    <div>
                                        <h2 class="text-lg font-semibold text-white">
                                            Order #{{ $order->id }}
                                        </h2>

                                        <p class="text-sm text-[var(--color-light-text)] mt-2">
                                            {{ $order->created_at->format('M d, Y') }}
                                        </p>

                                        <div class="mt-3">
                                            <span class="text-sm text-[var(--color-light-text)]">
                                                Status:
                                            </span>

                                            <span class="text-sm font-semibold text-[var(--color-accent-light)]">
                                                {{ ucfirst($order->status->status_name) }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="sm:text-right">
                                        <p class="text-xl font-bold text-white">
                                            ${{ number_format($order->total, 2) }}
                                        </p>

                                        <a
                                            href="{{ route('orders.show', $order) }}"
                                            class="store-text-link inline-flex items-center gap-2 mt-3"
                                        >
                                            View Order
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>

                    <div class="mt-8">
                        {{ $orders->links() }}
                    </div>
                @endif

            </div>
        </div>

    </div>
</x-app-layout>