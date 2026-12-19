
<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Page Header --}}
        <section class="bg-[var(--color-charcoal)] py-10">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">
                    {{ $product->category->name }}
                </p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    {{ $product->name }}
                </h1>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-6 py-12">

            {{-- Product Details --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

                {{-- Product Image --}}
                <div class="store-card overflow-hidden">
                    @if ($product->image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-[350px] sm:h-[500px] object-cover">
                    @else
                        <div class="store-product-placeholder h-[350px] sm:h-[500px]">
                            <span>No image available</span>
                        </div>
                    @endif
                </div>

                {{-- Product Information --}}
                <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-6 sm:p-8">

                    <p class="store-eyebrow">
                        {{ $product->category->name }}
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-[var(--color-charcoal)]">
                        {{ $product->name }}
                    </h2>

                    <p class="mt-5 text-3xl font-bold text-[var(--color-charcoal)]">
                        ${{ number_format((float) $product->price, 2) }}
                    </p>

                    <div class="mt-7 border-t border-[var(--color-border)]"></div>

                    {{-- Description --}}
                    @if ($product->description)
                        <div class="mt-7">
                            <h3 class="text-lg font-semibold text-[var(--color-charcoal)]">
                                Product Description
                            </h3>

                            <p class="mt-3 text-[var(--color-muted)] leading-relaxed whitespace-pre-line">
                                {{ $product->description }}
                            </p>
                        </div>
                    @endif

                    {{-- Stock Status --}}
                    <div class="mt-7">
                        @if ($product->stock > 0)
                            <p class="inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-hover)]">
                                <span class="w-2 h-2 rounded-full bg-[var(--color-accent)]"></span>
                                In Stock — {{ $product->stock }} available
                            </p>
                        @else
                            <p class="inline-flex items-center gap-2 text-sm font-semibold text-red-700">
                                <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                Currently Out of Stock
                            </p>
                        @endif
                    </div>

                    {{-- Add to Cart --}}
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}"
                            method="POST" class="mt-7">

                            @csrf

                            <label for="quantity" class="store-label">
                                Quantity
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                value="1"
                                min="1"
                                max="{{ $product->stock }}"
                                required
                                class="store-input max-w-32">

                            <button type="submit" class="store-btn w-full mt-5">
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <button type="button"
                            disabled
                            class="w-full mt-7 px-6 py-3 rounded-lg bg-[var(--color-surface-alt)] text-[var(--color-muted)] font-semibold cursor-not-allowed">
                            Out of Stock
                        </button>
                    @endif

                    {{-- Back Link --}}
                    <div class="mt-8 pt-6 border-t border-[var(--color-border)]">
                        <a href="{{ route('products.category', $product->category->slug) }}"
                            class="store-text-link">
                            ← Back to {{ $product->category->name }}
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
