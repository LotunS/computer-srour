<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Page Header --}}
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">YOUR SHOPPING BAG</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Shopping Cart
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Review your items before proceeding to checkout.
                </p>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-6 py-12">

            @if ($cart->items->isEmpty())

                {{-- Empty Cart --}}
                <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-10 sm:p-16 text-center">

                    <div class="mx-auto w-16 h-16 rounded-full bg-[var(--color-charcoal)] flex items-center justify-center">
                        <svg class="w-8 h-8 text-[var(--color-accent)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 3h2l2.4 12.4a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6" />
                            <circle cx="10" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                        </svg>
                    </div>

                    <h2 class="mt-6 text-2xl font-bold text-[var(--color-charcoal)]">
                        Your Cart Is Empty
                    </h2>

                    <p class="mt-2 text-[var(--color-muted)]">
                        You haven't added any products to your cart yet.
                    </p>

                    <a href="{{ route('products.index') }}" class="store-btn mt-7">
                        Browse Products
                    </a>
                </div>

            @else

                @php
                    $total = 0;
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- Cart Items --}}
                    <div class="lg:col-span-2 space-y-4">

                        @foreach ($cart->items as $item)
                            @php
                                $subtotal = $item->product->price * $item->quantity;
                                $total += $subtotal;
                            @endphp

                            <div class="store-card p-5 sm:p-6">

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">

                                    {{-- Product Information --}}
                                    <div class="flex-1">
                                        <p class="store-eyebrow text-xs">
                                            {{ $item->product->category->name }}
                                        </p>

                                        <h3 class="mt-2 text-lg font-semibold text-white">
                                            {{ $item->product->name }}
                                        </h3>

                                        <p class="mt-2 text-sm text-[var(--color-light-text)]">
                                            ${{ number_format((float) $item->product->price, 2) }}
                                            per item
                                        </p>
                                    </div>

                                    {{-- Subtotal --}}
                                    <div class="sm:text-right">
                                        <p class="text-xs text-[var(--color-light-text)]">
                                            Subtotal
                                        </p>

                                        <p class="mt-1 text-xl font-bold text-white">
                                            ${{ number_format((float) $subtotal, 2) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-5 pt-5 border-t store-product-divider flex flex-wrap items-center justify-between gap-4">

                                    {{-- Quantity Update --}}
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                        class="flex flex-wrap items-center gap-3">

                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <label for="quantity-{{ $item->id }}" class="block text-xs text-[var(--color-light-text)] mb-1">
                                                Quantity
                                            </label>

                                            <input
                                                type="number"
                                                name="quantity"
                                                id="quantity-{{ $item->id }}"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                max="{{ $item->product->stock }}"
                                                required
                                                class="store-input w-20"
                                            >
                                        </div>

                                        <button type="submit" class="store-btn mt-5">
                                            Update
                                        </button>
                                    </form>

                                    {{-- Remove Item --}}
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-sm font-semibold text-red-400 hover:text-red-300 transition">
                                            Remove
                                        </button>
                                    </form>

                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- Order Summary --}}
                    <div class="lg:col-span-1">
                        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-6 sticky top-6">

                            <h2 class="text-xl font-bold text-[var(--color-charcoal)]">
                                Order Summary
                            </h2>

                            <div class="mt-6 pt-5 border-t border-[var(--color-border)] flex justify-between items-center">

                                <span class="font-semibold text-[var(--color-charcoal)]">
                                    Total
                                </span>

                                <span class="text-2xl font-bold text-[var(--color-charcoal)]">
                                    ${{ number_format((float) $total, 2) }}
                                </span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="store-btn w-full mt-7">
                                Proceed to Checkout
                            </a>

                            <a href="{{ route('products.index') }}"
                                class="block mt-5 text-center text-sm font-semibold text-[var(--color-accent-hover)] hover:text-[var(--color-charcoal)]">
                                Continue Shopping
                            </a>
                        </div>
                    </div>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>