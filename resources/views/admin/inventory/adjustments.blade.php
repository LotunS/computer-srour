<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">INVENTORY MANAGEMENT</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Stock Adjustments
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Manage inventory levels and review stock history for {{ $product->name }}.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Current Stock --}}
            <div class="admin-stat-card rounded-xl p-6">
                <p class="text-sm font-medium store-muted">Current Stock</p>
                <p class="mt-2 text-4xl font-bold text-white">
                    {{ $product->stock }}
                    <span class="text-base font-medium store-muted">units</span>
                </p>
            </div>

            {{-- Adjust Inventory --}}
            <div class="admin-card p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-[var(--color-light-text)]">
                        Adjust Inventory
                    </h2>
                    <p class="mt-1 text-sm store-muted">
                        Record a stock increase or decrease with a reason.
                    </p>
                </div>

                <form method="POST"
                    action="{{ route('admin.products.stock-adjustments.store', $product) }}"
                    class="space-y-5">
                    @csrf

                    <div>
                        <label for="quantity" class="store-label mb-2 block text-sm font-medium">
                            Quantity Adjustment
                        </label>

                        <input
                            id="quantity"
                            name="quantity"
                            type="number"
                            required
                            value="{{ old('quantity') }}"
                            placeholder="Example: 10 or -3"
                            class="store-input w-full"
                        >

                        <p class="mt-2 text-xs store-muted">
                            Positive numbers add stock; negative numbers remove stock.
                        </p>

                        @error('quantity')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reason" class="store-label mb-2 block text-sm font-medium">
                            Reason
                        </label>

                        <textarea
                            id="reason"
                            name="reason"
                            required
                            maxlength="500"
                            rows="3"
                            placeholder="Explain why this adjustment is being made..."
                            class="store-input w-full"
                        >{{ old('reason') }}</textarea>

                        @error('reason')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="submit" class="store-btn rounded-lg px-6 py-3 text-sm font-semibold transition">
                            Adjust Stock
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                            class="store-btn-secondary rounded-lg px-6 py-3 text-sm font-semibold transition">
                            Back to Products
                        </a>
                    </div>
                </form>
            </div>

            {{-- Adjustment History --}}
            <div class="admin-card overflow-hidden">
                <div class="border-b border-[var(--color-border)] p-6">
                    <h2 class="text-xl font-semibold text-[var(--color-light-text)]">
                        Adjustment History
                    </h2>
                    <p class="mt-1 text-sm store-muted">
                        A record of all inventory changes for this product.
                    </p>
                </div>

                @if ($adjustments->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <h3 class="font-semibold text-[var(--color-light-text)]">
                            No adjustments recorded
                        </h3>
                        <p class="mt-2 text-sm store-muted">
                            Stock changes will appear here.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-[var(--color-charcoal)] text-[var(--color-light-text)]">
                                <tr>
                                    <th class="px-5 py-4 text-left font-medium">Date</th>
                                    <th class="px-5 py-4 text-left font-medium">Change</th>
                                    <th class="px-5 py-4 text-left font-medium">Previous Stock</th>
                                    <th class="px-5 py-4 text-left font-medium">New Stock</th>
                                    <th class="px-5 py-4 text-left font-medium">Reason</th>
                                    <th class="px-5 py-4 text-left font-medium">Admin</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[var(--color-border)]">
                                @foreach ($adjustments as $adjustment)
                                    <tr class="transition hover:bg-[var(--color-card-hover)]">
                                        <td class="whitespace-nowrap px-5 py-4 store-muted">
                                            {{ $adjustment->created_at->format('Y-m-d H:i') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 font-semibold {{ $adjustment->quantity > 0 ? 'admin-accent-light' : 'text-red-400' }}">
                                            {{ $adjustment->quantity > 0 ? '+' : '' }}{{ $adjustment->quantity }}
                                        </td>

                                        <td class="px-5 py-4 text-[var(--color-light-text)]">
                                            {{ $adjustment->previous_stock }}
                                        </td>

                                        <td class="px-5 py-4 font-semibold text-[var(--color-light-text)]">
                                            {{ $adjustment->new_stock }}
                                        </td>

                                        <td class="min-w-48 px-5 py-4 store-muted">
                                            {{ $adjustment->reason }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 store-muted">
                                            {{ $adjustment->user->name }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-[var(--color-border)] p-5">
                        {{ $adjustments->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>