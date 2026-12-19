<x-app-layout>
    <div>

        {{-- Hero --}}
        <section class="store-hero overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 py-24 sm:py-32">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

                    <div class="max-w-xl">
                        <p class="store-eyebrow">
                            COMPUTER SROUR
                        </p>

                        <h1 class="store-hero-title mt-7 text-5xl sm:text-6xl font-bold leading-tight tracking-tight">
                            Technology for a better everyday.
                        </h1>

                        <p class="store-hero-description mt-6 text-lg leading-relaxed max-w-lg">
                            Discover electronics and accessories that bring
                            convenience, performance and entertainment together.
                        </p>

                        <div class="mt-9 flex items-center gap-6">
                            <a href="{{ route('products.index') }}" class="store-btn">
                                Explore Products
                            </a>

                            <a href="#categories" class="text-sm font-semibold text-[var(--color-light-text)] no-underline hover:text-[var(--color-accent)] transition">
                                Browse Categories →
                            </a>
                        </div>
                    </div>

                    <div class="hidden lg:flex justify-center">
                        <div class="store-hero-panel">

                            <div class="absolute w-64 h-64 rounded-full bg-[var(--color-accent)]/20 blur-3xl top-8 right-8"></div>

                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-48 h-56 rounded-2xl bg-[var(--color-surface)] shadow-2xl rotate-[-8deg] p-3">
                                    <div class="h-full rounded-xl bg-[var(--color-surface-alt)] flex items-center justify-center">
                                        <div class="w-24 h-32 rounded-xl bg-[var(--color-charcoal)] shadow-lg flex items-center justify-center">
                                            <div class="w-3 h-3 rounded-full bg-[var(--color-accent)]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute bottom-6 left-6">
                                <p class="store-eyebrow text-xs">
                                    Computer Srour
                                </p>
                                <p class="mt-1 text-sm text-[var(--color-light-text)]">
                                    Everyday technology.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- Categories --}}
        <section id="categories" class="store-section">
            <div class="max-w-7xl mx-auto px-6 py-20">

                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-9">
                    <div>
                        <p class="store-eyebrow">
                            Find what you need
                        </p>

                        <h2 class="store-section-title mt-2 text-3xl font-bold">
                            Explore Categories
                        </h2>

                        <p class="store-section-description mt-2">
                            Browse products by category.
                        </p>
                    </div>

                    <a href="{{ route('products.index') }}" class="store-text-link">
                        View all products →
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @forelse ($categories as $category)
                        <a href="{{ route('products.category', $category->slug) }}"
                            class="store-category-card store-card-hover">

                            <div class="store-category-icon">
                                <span class="text-lg">↗</span>
                            </div>

                            <h3 class="font-semibold">
                                {{ $category->name }}
                            </h3>

                            <p class="mt-2 text-sm store-muted">
                                {{ $category->products_count }} products
                            </p>
                        </a>
                    @empty
                        <p class="col-span-full store-section-description">
                            No categories available yet.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Products --}}
        <section class="store-section-alt border-y border-[var(--color-border)] py-20">
            <div class="max-w-7xl mx-auto px-6">

                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-9">
                    <div>
                        <p class="store-eyebrow">
                            Discover our collection
                        </p>

                        <h2 class="store-section-title mt-2 text-3xl font-bold">
                            Popular Products
                        </h2>

                        <p class="store-section-description mt-2">
                            Take a look at some of our available products.
                        </p>
                    </div>

                    <a href="{{ route('products.index') }}" class="store-text-link">
                        Browse all →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse ($featuredProducts as $product)
                        <a href="{{ route('products.show', [
                            'category' => $product->category->slug,
                            'product' => $product->slug,
                        ]) }}"
                            class="store-card store-card-hover block overflow-hidden no-underline group">

                            @if ($product->image)
                                <div class="overflow-hidden bg-[var(--color-surface)]">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="store-product-image group-hover:scale-105">
                                </div>
                            @else
                                <div class="store-product-placeholder">
                                    <span class="text-sm">
                                        No image available
                                    </span>
                                </div>
                            @endif

                            <div class="p-5">
                                <p class="store-eyebrow text-xs">
                                    {{ $product->category->name }}
                                </p>

                                <h3 class="store-product-title mt-3 font-semibold text-lg transition group-hover:text-[var(--color-accent)]">
                                    {{ $product->name }}
                                </h3>

                                <div class="mt-5 pt-4 border-t store-product-divider flex items-center justify-between">
                                    <p class="store-product-price text-lg font-bold">
                                        {{ number_format((float) $product->price, 2) }}
                                    </p>

                                    <span class="store-product-action">
                                        View →
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-full store-section-description">
                            No products available yet.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Closing CTA --}}
        <section class="store-cta py-16">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <p class="store-eyebrow">
                    Computer Srour
                </p>

                <h2 class="mt-4 text-3xl font-bold text-white">
                    Find your next essential.
                </h2>

                <p class="mt-4 store-hero-description">
                    Explore our full collection and find what you need.
                </p>

                <a href="{{ route('products.index') }}" class="store-btn mt-7">
                    Shop All Products
                </a>
            </div>
        </section>

    </div>
</x-app-layout>