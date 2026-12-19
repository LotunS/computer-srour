<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">ADMINISTRATION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Products
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Manage your product catalog, pricing, and availability.
                </p>
            </div>
        </section>
    </x-slot>

    <div
        class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8"
        x-data="productFilters(@js($filters['status'] ?? ''))">
        <div class="mx-auto max-w-7xl space-y-6">

            @if (session('success'))
                <div class="rounded-xl border border-[var(--color-accent)]/30 bg-[var(--color-surface)] px-5 py-4 text-sm admin-accent">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Toolbar --}}
            <section class="admin-card flex flex-col gap-5 p-5 sm:p-6">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    {{-- Search --}}
                    <div class="relative w-full sm:max-w-sm">
                        <label for="search" class="sr-only">Search products</label>

                        <div class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[var(--color-muted)]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                <path d="m16 16 4 4" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>

                        <input
                            x-ref="search"
                            id="search"
                            type="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search products..."
                            @input="applyFilters()"
                            class="store-input w-full pl-10"
                        >
                    </div>

                    {{-- Add Product --}}
                    <a href="{{ route('admin.products.create') }}"
                        class="store-btn inline-flex items-center justify-center px-5 py-3 text-sm font-semibold">
                        + Add Product
                    </a>
                </div>

                <div class="flex flex-col gap-4 border-t border-[var(--color-border)] pt-5 sm:flex-row sm:items-center sm:justify-between">

                    {{-- Category --}}
                    <div class="flex items-center gap-3">
                        <label for="category_id" class="store-label text-sm font-medium">
                            Category
                        </label>

                        <select
                            x-ref="category"
                            id="category_id"
                            @change="applyFilters()"
                            class="store-input min-w-0"
                        >
                            <option value="">All Categories</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(($filters['category_id'] ?? '') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="mr-1 store-label text-sm font-medium">
                            Status
                        </span>

                        <button
                            type="button"
                            @click="status = ''; applyFilters()"
                            :class="status === ''
                                ? 'bg-[var(--color-accent)] text-[var(--color-charcoal)]'
                                : 'bg-[var(--color-charcoal)] text-[var(--color-light-text)] hover:bg-[var(--color-card-hover)]'"
                            class="rounded-lg px-4 py-2 text-sm font-medium transition"
                            :aria-pressed="status === ''"
                        >
                            All
                        </button>

                        <button
                            type="button"
                            @click="status = 'active'; applyFilters()"
                            :class="status === 'active'
                                ? 'bg-[var(--color-accent)] text-[var(--color-charcoal)]'
                                : 'bg-[var(--color-charcoal)] text-[var(--color-light-text)] hover:bg-[var(--color-card-hover)]'"
                            class="rounded-lg px-4 py-2 text-sm font-medium transition"
                            :aria-pressed="status === 'active'"
                        >
                            Active
                        </button>

                        <button
                            type="button"
                            @click="status = 'inactive'; applyFilters()"
                            :class="status === 'inactive'
                                ? 'bg-[var(--color-accent)] text-[var(--color-charcoal)]'
                                : 'bg-[var(--color-charcoal)] text-[var(--color-light-text)] hover:bg-[var(--color-card-hover)]'"
                            class="rounded-lg px-4 py-2 text-sm font-medium transition"
                            :aria-pressed="status === 'inactive'"
                        >
                            Inactive
                        </button>
                    </div>

                    {{-- Clear --}}
                    <button
                        type="button"
                        @click="clearFilters()"
                        class="text-left text-sm font-medium admin-accent-light transition hover:text-white"
                    >
                        Clear filters
                    </button>
                </div>
            </section>

            {{-- Results --}}
            <div
                x-ref="results"
                @click.capture="handlePagination($event)"
                class="space-y-4"
            >
                @include('admin.products._results', ['products' => $products])
            </div>

            {{-- Loading indicator --}}
            <div x-show="loading" x-cloak
                class="fixed bottom-6 right-6 rounded-lg bg-[var(--color-charcoal)] px-4 py-3 text-sm font-medium text-white shadow-lg">
                Updating products...
            </div>

        </div>
    </div>
</x-app-layout>