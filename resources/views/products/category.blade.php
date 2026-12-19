<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Category Header --}}
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">EXPLORE OUR COLLECTION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    {{ $category->name }}
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Discover products in this category.
                </p>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-6 py-12">

            {{-- Results Header --}}
            <div class="flex items-center justify-between gap-4 mb-7">
                <div>
                    <h2 class="text-2xl font-bold text-[var(--color-charcoal)]">
                        {{ $category->name }} Products
                    </h2>

                    <p class="mt-1 text-sm text-[var(--color-muted)]">
                        {{ $products->total() }} products available
                    </p>
                </div>

                <a href="{{ route('products.index') }}" class="store-text-link">
                    All Products →
                </a>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @forelse ($products as $product)
                    <a
                        href="{{ route('products.show', [
                            'category' => $category->slug,
                            'product' => $product->slug,
                        ]) }}"
                        class="store-card store-card-hover group block overflow-hidden no-underline"
                    >
                        {{-- Product Image --}}
                        @if ($product->image)
                            <div class="overflow-hidden bg-[var(--color-surface)]">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="store-product-image group-hover:scale-105"
                                >
                            </div>
                        @else
                            <div class="store-product-placeholder">
                                <span class="text-sm">
                                    No image available
                                </span>
                            </div>
                        @endif

                        {{-- Product Information --}}
                        <div class="p-5">
                            <p class="store-eyebrow text-xs">
                                {{ $category->name }}
                            </p>

                            <h3 class="store-product-title mt-3 text-lg font-semibold group-hover:text-[var(--color-accent-light)] transition">
                                {{ $product->name }}
                            </h3>

                            <div class="mt-5 pt-4 border-t store-product-divider flex items-center justify-between">
                                <p class="store-product-price text-lg font-bold">
                                    ${{ number_format((float) $product->price, 2) }}
                                </p>

                                <span class="store-product-action">
                                    View →
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-12 text-center">
                        <h3 class="text-xl font-semibold text-[var(--color-charcoal)]">
                            No Products Found
                        </h3>

                        <p class="mt-2 text-[var(--color-muted)]">
                            There are currently no products in this category.
                        </p>

                        <a href="{{ route('products.index') }}" class="store-btn inline-flex mt-6">
                            Browse All Products
                        </a>
                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>