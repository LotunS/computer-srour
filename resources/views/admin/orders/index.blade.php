<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">ADMINISTRATION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Orders
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Review customer orders and monitor their progress.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Customer search --}}
            <form method="GET" action="{{ route('admin.orders.index') }}"
                class="admin-card flex flex-col gap-4 p-5 sm:flex-row sm:items-end">

                <div class="flex-1">
                    <label for="user_id" class="store-label mb-2 block text-sm font-medium">
                        Customer
                    </label>

                    <select id="user_id" name="user_id" onchange="this.form.submit()" class="store-input w-full">
                        <option value="">All Customers</option>

                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected((string) $selectedUserId === (string) $customer->id)>
                                {{ $customer->name }} — {{ $customer->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1">
                    <label for="status_id" class="store-label mb-2 block text-sm font-medium">
                        Order Status
                    </label>

                    <select id="status_id" name="status_id" onchange="this.form.submit()" class="store-input w-full">
                        <option value="">All Statuses</option>

                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected((string) $selectedStatusId === (string) $status->id)>
                                {{ ucfirst($status->status_name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if ($selectedUserId || $selectedStatusId)
                    <a href="{{ route('admin.orders.index') }}"
                        class="store-btn-secondary rounded-lg px-5 py-2.5 text-sm font-semibold transition">
                        Clear Filters
                    </a>
                @endif
            </form>

            {{-- Orders --}}
            <div class="admin-card overflow-hidden">
                @forelse ($orders as $order)
                    <div class="flex flex-col gap-5 border-b border-[var(--color-border)] p-5 transition last:border-b-0 hover:bg-[var(--color-card-hover)] sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-lg font-semibold text-[var(--color-light-text)]">
                                    Order #{{ $order->id }}
                                </h3>

                                <span class="rounded-full bg-[var(--color-charcoal)] px-3 py-1 text-xs font-medium admin-accent-light">
                                    {{ ucfirst($order->status->status_name) }}
                                </span>
                            </div>

                            <p class="mt-2 text-sm text-[var(--color-light-text)]">
                                {{ $order->user->name }}
                            </p>

                            <p class="mt-1 text-xs store-muted">
                                {{ $order->user->email }}
                            </p>

                            <p class="mt-1 text-xs store-muted">
                                {{ $order->created_at->format('M d, Y · H:i') }}
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 sm:items-end">
                            <div class="sm:text-right">
                                <p class="text-xl font-semibold text-[var(--color-light-text)]">
                                    ${{ number_format($order->total, 2) }}
                                </p>

                                <p class="mt-1 text-sm store-muted">
                                    Payment:
                                    <span class="font-medium admin-accent-light">
                                        {{ ucfirst($order->payment->status->status_name) }}
                                    </span>
                                </p>
                            </div>

                            <a href="{{ route('admin.orders.show', $order) }}"
                                class="store-btn inline-flex items-center justify-center rounded-lg px-5 py-2.5 text-sm font-semibold transition">
                                View Order
                            </a>
                        </div>

                    </div>
                @empty
                    <div class="px-6 py-16 text-center">
                        <h3 class="text-lg font-semibold text-[var(--color-light-text)]">
                            No orders found
                        </h3>

                        <p class="mt-2 text-sm store-muted">
                            Customer orders will appear here.
                        </p>
                    </div>
                @endforelse
            </div>

            {{ $orders->links() }}

        </div>
    </div>
</x-app-layout>