<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">ADMINISTRATION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Dashboard
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    An overview of your store's activity.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-10">

            {{-- Overview --}}
            <section>
                <div class="mb-5">
                    <h3 class="text-lg font-bold text-[var(--color-text)]">Overview</h3>
                    <p class="mt-1 text-sm store-muted">
                        Your store at a glance.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- Total Products --}}
                    <div class="admin-stat-card relative overflow-hidden rounded-2xl p-6 text-white shadow-sm">
                        <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.04]"></div>

                        <p class="text-sm font-medium store-muted">
                            Total Products
                        </p>

                        <p class="mt-3 text-4xl font-bold tracking-tight">
                            {{ $totalProducts }}
                        </p>

                        <p class="mt-2 text-xs admin-accent-light">
                            Products in your catalog
                        </p>
                    </div>

                    {{-- Low Stock --}}
                    <div class="admin-stat-card-secondary relative overflow-hidden rounded-2xl p-6 text-white shadow-sm">
                        <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.04]"></div>

                        <p class="text-sm font-medium store-muted">
                            Low Stock Products
                        </p>

                        <p class="mt-3 text-4xl font-bold tracking-tight admin-accent-light">
                            {{ $lowStockCount }}
                        </p>

                        <a href="{{ route('admin.inventory.low-stock') }}"
                            class="mt-3 inline-flex items-center gap-2 text-sm font-medium admin-accent-light transition hover:text-white">
                            Review inventory
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Quick Actions --}}
            <section>
                <div class="mb-5">
                    <h3 class="text-lg font-bold text-[var(--color-text)]">Quick Actions</h3>
                    <p class="mt-1 text-sm store-muted">
                        Navigate to the main management areas.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ([
                        ['Products', 'Manage your products and catalog.', 'admin.products.index'],
                        ['Categories', 'Organize your product categories.', 'admin.categories.index'],
                        ['Orders', 'View and manage customer orders.', 'admin.orders.index'],
                        ['Low Stock', 'Review products needing restocking.', 'admin.inventory.low-stock'],
                    ] as [$title, $description, $route])
                        <a href="{{ route($route) }}"
                            class="admin-link-card group rounded-2xl p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">

                            <div class="flex items-center justify-between">
                                <h4 class="font-semibold text-[var(--color-light-text)]">
                                    {{ $title }}
                                </h4>

                                <span class="text-lg admin-accent-light transition-transform duration-200 group-hover:translate-x-1"
                                    aria-hidden="true">
                                    &rarr;
                                </span>
                            </div>

                            <p class="mt-3 text-sm leading-relaxed store-muted">
                                {{ $description }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- Recent Activity --}}
            <section class="admin-card overflow-hidden rounded-2xl shadow-sm">

                <div class="border-b border-[var(--color-border)] px-5 py-5 sm:px-6">
                    <h3 class="text-lg font-bold text-[var(--color-light-text)]">
                        Recent Stock Adjustments
                    </h3>
                    <p class="mt-1 text-sm store-muted">
                        The latest changes made to your inventory.
                    </p>
                </div>

                @forelse ($recentAdjustments as $adjustment)
                    <div class="admin-activity-row flex flex-col gap-3 border-b border-[var(--color-border)] px-5 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                        <div class="min-w-0">
                            <p class="truncate font-semibold text-[var(--color-light-text)]">
                                {{ $adjustment->product->name }}
                            </p>

                            <p class="mt-1 text-sm store-muted">
                                Adjusted by {{ $adjustment->user->name }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end sm:gap-1">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold
                                {{ $adjustment->quantity > 0
                                    ? 'bg-[var(--color-accent)]/15 text-[var(--color-accent-light)]'
                                    : 'bg-red-400/10 text-red-300' }}">
                                {{ $adjustment->quantity > 0 ? '+' : '' }}{{ $adjustment->quantity }}
                            </span>

                            <p class="text-xs store-muted">
                                {{ $adjustment->created_at->format('M d, Y · H:i') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center sm:px-6">
                        <p class="font-medium text-[var(--color-light-text)]">
                            No stock adjustments yet
                        </p>
                        <p class="mt-2 text-sm store-muted">
                            Inventory changes will appear here.
                        </p>
                    </div>
                @endforelse

            </section>

        </div>
    </div>
</x-app-layout>