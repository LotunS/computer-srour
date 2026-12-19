{{-- Product Count --}}
<div class="flex items-center justify-between">
    <p class="text-sm store-muted">
        Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
        of {{ $products->total() }} products
    </p>
</div>

{{-- Products List --}}
<div class="admin-card overflow-hidden">
    @forelse ($products as $product)
        <div class="flex flex-col gap-5 border-b border-[var(--color-border)] p-5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div class="flex min-w-0 items-center gap-4">
                @if ($product->image)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                        alt="{{ $product->name }}"
                        class="h-20 w-20 shrink-0 rounded-lg border border-[var(--color-border)] object-cover"
                    >
                @else
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg bg-[var(--color-charcoal)] text-xs text-[var(--color-light-text)]">
                        No image
                    </div>
                @endif

                <div class="min-w-0">
                    <h3 class="truncate font-semibold text-[var(--color-light-text)]">
                        {{ $product->name }}
                    </h3>

                    <p class="mt-1 text-sm store-muted">
                        {{ $product->category->name }}
                    </p>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                        <span class="font-semibold admin-accent-light">
                            ${{ number_format($product->price, 2) }}
                        </span>

                        <span class="text-[var(--color-light-text)]">
                            Stock: {{ $product->stock }}
                        </span>

                        @if ($product->is_active)
                            <span class="rounded-full bg-[var(--color-accent)]/15 px-2.5 py-1 text-xs font-medium admin-accent-light">
                                Active
                            </span>
                        @else
                            <span class="rounded-full bg-[var(--color-muted)]/20 px-2.5 py-1 text-xs font-medium text-[var(--color-light-text)]">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-sm font-medium sm:justify-end">
                <a href="{{ route('admin.products.edit', $product) }}"
                    class="admin-accent-light transition hover:text-white">
                    Edit
                </a>

                <a href="{{ route('admin.products.stock-adjustments.index', $product) }}"
                    class="admin-accent-light transition hover:text-white">
                    Manage Stock
                </a>

                <form action="{{ route('admin.products.destroy', $product) }}"
                    method="POST"
                    onsubmit="return confirm('Delete this product?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="text-red-400 transition hover:text-red-300">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="px-6 py-16 text-center">
            <h3 class="font-semibold text-[var(--color-light-text)]">
                No products found
            </h3>
            <p class="mt-2 text-sm store-muted">
                Try changing your search or filters.
            </p>
        </div>
    @endforelse
</div>

<div>
    {{ $products->links() }}
</div>