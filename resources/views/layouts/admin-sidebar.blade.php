@php
    $adminLinks = [
        [
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'active' => 'admin.dashboard',
            'icon' => 'M3 3h8v8H3z M13 3h8v5h-8z M13 10h8v11h-8z M3 13h8v8H3z',
        ],
        [
            'label' => 'Products',
            'route' => 'admin.products.index',
            'active' => 'admin.products.*',
            'icon' => 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8',
        ],
        [
            'label' => 'Categories',
            'route' => 'admin.categories.index',
            'active' => 'admin.categories.*',
            'icon' => 'M3 4h8v8H3z M13 4h8v8h-8z M3 14h8v6H3z M13 14h8v6h-8z',
        ],
        [
            'label' => 'Orders',
            'route' => 'admin.orders.index',
            'active' => 'admin.orders.*',
            'icon' => 'M6 3h12v18H6z M9 3V2h6v1 M9 8h6 M9 12h6 M9 16h4',
        ],
        [
            'label' => 'Low Stock',
            'route' => 'admin.inventory.low-stock',
            'active' => 'admin.inventory.*',
            'icon' => 'M12 3 2.5 20h19L12 3z M12 9v5 M12 17h.01',
        ],
    ];
@endphp

{{-- Desktop Sidebar --}}
<aside x-data="{ expanded: false }" class="relative z-50 hidden w-16 shrink-0 lg:block">
    <div class="sticky top-16 h-[calc(100vh-4rem)]">
        <div @mouseenter="expanded = true" @mouseleave="expanded = false" :class="expanded ? 'w-64' : 'w-16'"
            class="admin-sidebar pointer-events-auto absolute inset-y-0 left-0 z-50 overflow-hidden rounded-r-2xl transition-all duration-300 ease-in-out">

            {{-- Sidebar Header --}}
            <div class="admin-sidebar-header flex h-16 items-center px-4">
                <span x-show="expanded" x-transition.opacity
                    class="whitespace-nowrap text-sm font-semibold tracking-wider">
                    ADMIN PANEL
                </span>
            </div>

            {{-- Navigation Links --}}
            <nav class="space-y-2 p-2">
                @foreach ($adminLinks as $item)
                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                        aria-current="{{ request()->routeIs($item['active']) ? 'page' : 'false' }}"
                        :class="expanded ? 'justify-start px-3' : 'justify-center px-0'"
                        class="admin-sidebar-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}">

                        <span class="admin-sidebar-icon">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $item['icon'] }}" />
                            </svg>
                        </span>

                        <span x-show="expanded" x-transition.opacity class="whitespace-nowrap text-sm font-medium">
                            {{ $item['label'] }}
                        </span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
</aside>

{{-- Mobile Sidebar Drawer --}}
<div x-data="{ open: false }" @toggle-admin-sidebar.window="open = !open" @keydown.escape.window="open = false">

    {{-- Backdrop --}}
    <div x-cloak x-show="open" x-transition.opacity @click="open = false"
        class="fixed inset-0 z-[80] bg-black/50 lg:hidden">
    </div>

    {{-- Drawer --}}
    <aside x-cloak x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="admin-sidebar fixed inset-y-0 left-0 z-[90] w-72 max-w-[85vw] rounded-r-2xl lg:hidden">

        <div class="admin-sidebar-header flex h-16 items-center justify-between px-5">
            <span class="font-semibold tracking-wider">ADMIN PANEL</span>

            <button type="button" @click="open = false" aria-label="Close admin navigation"
                class="rounded-lg p-2 admin-sidebar-muted transition hover:bg-white/10 hover:text-white">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="space-y-2 p-4">
            @foreach ($adminLinks as $item)
                <a href="{{ route($item['route']) }}" @click="open = false"
                    class="admin-sidebar-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}">

                    <span class="admin-sidebar-icon">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $item['icon'] }}" />
                        </svg>
                    </span>

                    <span class="text-sm font-medium">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Mobile Account Links --}}
        <div class="admin-sidebar-divider absolute inset-x-0 bottom-0 border-t p-4">
            <p class="mb-3 px-4 text-sm admin-sidebar-muted">
                {{ Auth::user()->name }}
            </p>

            <a href="{{ route('profile.edit') }}" class="admin-sidebar-link text-sm">
                Profile Settings
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-sidebar-link w-full text-left text-sm">
                    Log Out
                </button>
            </form>
        </div>
    </aside>
</div>