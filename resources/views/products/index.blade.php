
<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Page Header --}}
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">COMPUTER SROUR</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Our Products
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Explore our collection and find what you need.
                </p>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-6 py-12">

            {{-- Filters --}}
            <form method="GET" action="{{ route('products.index') }}"
                class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-6 mb-10">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[var(--color-charcoal)]">
                            Find Products
                        </h2>
                        <p class="text-sm text-[var(--color-muted)] mt-1">
                            Search, filter and sort our collection.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    {{-- Search --}}
                    <div>
                        <label for="search" class="store-label">
                            Search
                        </label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                            placeholder="Product name..." class="store-input">
                    </div>

                    {{-- Category --}}
                    <div>
                        <label for="category" class="store-label">
                            Category
                        </label>
                        <select name="category" id="category" class="store-input">
                            <option value="">All categories</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sorting --}}
                    <div>
                        <label for="sort" class="store-label">
                            Sort by
                        </label>
                        <select name="sort" id="sort" class="store-input">
                            <option value="newest" @selected(request('sort', 'newest') === 'newest')>
                                Newest
                            </option>

                            <option value="price_asc" @selected(request('sort') === 'price_asc')>
                                Price: Low to High
                            </option>

                            <option value="price_desc" @selected(request('sort') === 'price_desc')>
                                Price: High to Low
                            </option>
                        </select>
                    </div>

                    {{-- Minimum Price --}}
                    <div>
                        <label for="min_price" class="store-label">
                            Minimum Price
                        </label>
                        <input type="number" name="min_price" id="min_price" min="0" step="0.01"
                            value="{{ request('min_price') }}" placeholder="0.00" class="store-input">
                    </div>

                    {{-- Maximum Price --}}
                    <div>
                        <label for="max_price" class="store-label">
                            Maximum Price
                        </label>
                        <input type="number" name="max_price" id="max_price" min="0" step="0.01"
                            value="{{ request('max_price') }}" placeholder="No maximum" class="store-input">
                    </div>

                </div>

                <div class="flex flex-wrap gap-3 mt-6">
                    <button type="submit" class="store-btn">
                        Apply Filters
                    </button>

                    <a href="{{ route('products.index') }}" class="store-btn store-btn-secondary">
                        Clear Filters
                    </a>
                </div>
            </form>

            {{-- Results Header --}}
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-[var(--color-charcoal)]">
                        Browse Collection
                    </h2>
                    <p class="text-sm text-[var(--color-muted)] mt-1">
                        {{ $products->total() }} products found
                    </p>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @forelse ($products as $product)
                    <a href="{{ route('products.show', [
                        'category' => $product->category->slug,
                        'product' => $product->slug,
                    ]) }}" class="store-card store-card-hover group block overflow-hidden no-underline">

                        {{-- Product Image --}}
                        @if ($product->image)
                            <div class="overflow-hidden bg-[var(--color-surface)]">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                    alt="{{ $product->name }}" class="store-product-image group-hover:scale-105">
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
                                {{ $product->category->name }}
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
                            No products found
                        </h3>

                        <p class="mt-2 text-[var(--color-muted)]">
                            Try changing your search or filters.
                        </p>

                        <a href="{{ route('products.index') }}" class="store-btn inline-flex mt-6">
                            View All Products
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
