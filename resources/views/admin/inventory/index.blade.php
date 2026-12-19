<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">INVENTORY MANAGEMENT</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Low Stock Products
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Monitor products that need inventory replenishment.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            @if (session('success'))
                <div class="rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] px-5 py-3 text-sm font-medium text-[var(--color-text)]">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Threshold Settings --}}
            <div class="admin-stat-card rounded-xl p-6">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-medium store-muted">
                            Low Stock Threshold
                        </p>

                        <p class="mt-2 text-4xl font-bold text-white">
                            {{ $threshold }}
                            <span class="text-base font-medium store-muted">units or fewer</span>
                        </p>

                        <p class="mt-2 text-sm store-muted">
                            Products at or below this stock level are considered low stock.
                        </p>
                    </div>

                    <form method="POST"
                        action="{{ route('admin.inventory.threshold.update') }}"
                        class="w-full sm:w-auto">
                        @csrf
                        @method('PATCH')

                        <label for="threshold" class="store-label mb-2 block text-sm font-medium">
                            Change threshold
                        </label>

                        <div class="flex gap-2">
                            <input
                                id="threshold"
                                name="threshold"
                                type="number"
                                min="0"
                                max="100000"
                                value="{{ old('threshold', $threshold) }}"
                                required
                                class="store-input w-full sm:w-32"
                            >

                            <button type="submit" class="store-btn shrink-0 rounded-lg px-5 py-2.5 text-sm font-semibold transition">
                                Save
                            </button>
                        </div>

                        @error('threshold')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </form>
                </div>
            </div>

            {{-- Low Stock Products --}}
            <div class="admin-card overflow-hidden">
                @if ($products->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <h3 class="text-lg font-semibold text-[var(--color-light-text)]">
                            No low-stock products
                        </h3>

                        <p class="mt-2 text-sm store-muted">
                            All products are currently above the stock threshold.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-[var(--color-charcoal)] text-[var(--color-light-text)]">
                                <tr>
                                    <th class="px-5 py-4 text-left font-medium">Product</th>
                                    <th class="px-5 py-4 text-left font-medium">Category</th>
                                    <th class="px-5 py-4 text-left font-medium">Stock</th>
                                    <th class="px-5 py-4 text-right font-medium">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[var(--color-border)]">
                                @foreach ($products as $product)
                                    <tr class="transition hover:bg-[var(--color-card-hover)]">
                                        <td class="px-5 py-4 font-semibold text-[var(--color-light-text)]">
                                            {{ $product->name }}
                                        </td>

                                        <td class="px-5 py-4 store-muted">
                                            {{ $product->category->name }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="inline-flex rounded-full bg-red-400/10 px-3 py-1 text-xs font-semibold text-red-400">
                                                {{ $product->stock }} units
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 text-right">
                                            <a href="{{ route('admin.products.stock-adjustments.index', $product) }}"
                                                class="store-btn inline-flex items-center justify-center rounded-lg px-4 py-2 text-xs font-semibold transition">
                                                Manage Stock
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-[var(--color-border)] p-5">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>