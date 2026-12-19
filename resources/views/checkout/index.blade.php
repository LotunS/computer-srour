<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Page Header --}}
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">COMPUTER SROUR</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Checkout
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Review your order and enter your delivery details.
                </p>
            </div>
        </section>

        <div class="store-section min-h-screen py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- Order Summary --}}
                    <div class="lg:col-span-2">
                        <div class="store-card rounded-2xl overflow-hidden">

                            <div class="p-6 sm:p-8 border-b border-[var(--color-border)]">
                                <h2 class="text-xl font-semibold text-white">
                                    Order Summary
                                </h2>

                                <p class="text-sm text-[var(--color-light-text)] mt-1">
                                    {{ $cart->items->count() }} {{ Str::plural('product', $cart->items->count()) }} in
                                    your order
                                </p>
                            </div>

                            @foreach ($cart->items as $item)
                                @php
                                    $subtotal = $item->product->price * $item->quantity;
                                @endphp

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
                                                ${{ number_format((float) $item->product->price, 2) }} each
                                            </p>
                                        </div>

                                        <p class="font-semibold text-[var(--color-accent-light)] whitespace-nowrap">
                                            ${{ number_format((float) $subtotal, 2) }}
                                        </p>

                                    </div>
                                </div>
                            @endforeach

                            <div class="p-6 sm:px-8 bg-[var(--color-card)] flex justify-between items-center">
                                <span class="font-medium text-[var(--color-light-text)]">
                                    Order Total
                                </span>

                                <span class="text-xl font-bold text-white">
                                    ${{ number_format((float) $total, 2) }}
                                </span>
                            </div>

                        </div>

                        <a href="{{ route('cart.index') }}"
                            class="inline-flex items-center gap-2 mt-6 text-sm text-[var(--color-accent)] hover:text-[var(--color-accent-light)] transition">
                            <span aria-hidden="true">&larr;</span>
                            Back to Cart
                        </a>
                    </div>

                    {{-- Checkout Details --}}
                    <div>
                        <div class="store-card rounded-2xl p-6 sm:p-8">

                            <h2 class="text-xl font-semibold text-white">
                                Checkout Details
                            </h2>

                            <p class="text-sm text-[var(--color-light-text)] mt-2">
                                Where should we deliver your order?
                            </p>

                            <form action="{{ route('checkout.store') }}" method="POST" class="mt-7 space-y-6">
                                @csrf

                                {{-- Shipping Address --}}
                                <div>
                                    <label for="shipping_address" class="store-label-light">
                                        Shipping Address
                                    </label>

                                    <textarea
                                        id="shipping_address"
                                        name="shipping_address"
                                        rows="4"
                                        class="store-input mt-2 w-full"
                                        placeholder="Enter your full delivery address"
                                        required
                                    >{{ old('shipping_address') }}</textarea>

                                    @error('shipping_address')
                                        <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Payment Method --}}
                                <div>
                                    <label for="payment_method" class="store-label-light">
                                        Payment Method
                                    </label>

                                    <select
                                        id="payment_method"
                                        name="payment_method"
                                        class="store-input mt-2 w-full"
                                        required
                                    >
                                        <option value="cash_on_delivery" @selected(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')>
                                            Cash on Delivery
                                        </option>

                                        <option value="pay_at_shop" @selected(old('payment_method') === 'pay_at_shop')>
                                            Pay at Shop
                                        </option>
                                    </select>

                                    @error('payment_method')
                                        <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Total --}}
                                <div class="border-t border-[var(--color-border)] pt-5">
                                    <div class="flex justify-between items-center">
                                        <span class="font-semibold text-white">
                                            Total
                                        </span>

                                        <span class="text-xl font-bold text-[var(--color-accent-light)]">
                                            ${{ number_format((float) $total, 2) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Place Order --}}
                                <button
                                    type="submit"
                                    class="store-btn w-full justify-center py-3 rounded-lg font-semibold"
                                >
                                    Place Order
                                </button>

                                <p class="text-xs text-center text-[var(--color-light-text)]">
                                    Please review your order before placing it.
                                </p>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</x-app-layout>