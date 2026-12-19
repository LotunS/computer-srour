<nav
    x-data="{ open: false }"
    class="storefront-navigation sticky {{ Auth::check() && Auth::user()->is_admin ? 'top-2' : 'top-0' }} z-50 {{ request()->routeIs('admin.*') ? 'admin-navigation' : '' }}"
>
    @if (Auth::user()?->is_admin)
        <x-view-switcher :href="route('admin.dashboard')" label="Admin View" />
    @endif

    {{-- Primary Navigation Menu --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14">
            <div class="flex">
                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <x-application-logo class="w-14 h-14" />
                    </a>
                </div>

                {{-- Desktop Navigation Links --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                    <div
                        class="relative flex items-center"
                        x-data="{ categoriesOpen: false }"
                        @mouseenter="categoriesOpen = true"
                        @mouseleave="categoriesOpen = false"
                    >
                        <a
                            href="{{ route('products.index') }}"
                            class="inline-flex items-center gap-2 h-14 px-1 border-b-2 text-sm font-medium
                                {{ request()->routeIs('products.*')
                                    ? 'border-[var(--color-accent)] text-white'
                                    : 'border-transparent text-[var(--color-light-text)] hover:text-white hover:border-[var(--color-accent)]' }}"
                        >
                            Products

                            <svg
                                class="w-4 h-4 transition-transform"
                                :class="{ 'rotate-180': categoriesOpen }"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>

                        <div
                            x-show="categoriesOpen"
                            x-transition
                            @click.outside="categoriesOpen = false"
                            class="absolute top-full left-0 mt-1 w-56 bg-[var(--color-card)] border border-[var(--color-border)] rounded-lg shadow-xl py-2 z-50"
                            style="display: none;"
                        >
                            @foreach ($navigationCategories as $category)
                                <a
                                    href="{{ route('products.category', $category->slug) }}"
                                    class="block px-4 py-2 text-sm
                                        {{ request()->route('category') === $category->slug
                                            ? 'text-[var(--color-accent-light)] bg-[var(--color-card-hover)]'
                                            : 'text-[var(--color-light-text)] hover:bg-[var(--color-card-hover)] hover:text-white' }}"
                                >
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                        {{ __('Orders') }}
                    </x-nav-link>
                </div>
            </div>

            @auth
                {{-- Desktop Account Dropdown --}}
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="admin-account-trigger inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                >
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>

                    @if (!request()->routeIs('admin.*'))
                        <div class="flex items-center">
                            <a
                                href="{{ route('cart.index') }}"
                                aria-label="Shopping cart"
                                class="relative inline-flex items-center justify-center p-2 text-[var(--color-light-text)] hover:text-white transition"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.4 12.4a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6" />
                                    <circle cx="10" cy="21" r="1" />
                                    <circle cx="19" cy="21" r="1" />
                                </svg>

                                @if ($cartItemCount > 0)
                                    <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 flex items-center justify-center rounded-full bg-[var(--color-accent)] text-[var(--color-charcoal)] text-xs font-bold">
                                        {{ $cartItemCount > 99 ? '99+' : $cartItemCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    @endif
                </div>
            @endauth

            @guest
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-nav-link :href="route('login')">
                        Log In
                    </x-nav-link>

                    <x-nav-link :href="route('register')">
                        Register
                    </x-nav-link>
                </div>
            @endguest

            {{-- Mobile Controls --}}
            <div class="-me-2 flex items-center sm:hidden">
                @auth
                    @if (!request()->routeIs('admin.*'))
                        <a
                            href="{{ route('cart.index') }}"
                            aria-label="Shopping cart"
                            class="relative inline-flex items-center justify-center p-2 text-[var(--color-light-text)] hover:text-white"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l2.4 12.4a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6" />
                                <circle cx="10" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                            </svg>

                            @if ($cartItemCount > 0)
                                <span class="absolute -top-0 -right-0 min-w-5 h-5 px-1 rounded-full bg-[var(--color-accent)] text-[var(--color-charcoal)] text-xs flex items-center justify-center">
                                    {{ $cartItemCount > 99 ? '99+' : $cartItemCount }}
                                </span>
                            @endif
                        </a>
                    @endif
                @endauth

                <button
                    @click="open = !open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-[var(--color-light-text)] hover:text-white hover:bg-[var(--color-card-hover)] focus:outline-none transition duration-150 ease-in-out"
                    aria-label="Toggle navigation"
                    :aria-expanded="open.toString()"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Responsive Navigation Menu --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <div x-data="{ categoriesOpen: false }">
                <div class="flex items-center">
                    <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                        Products
                    </x-responsive-nav-link>

                    <button
                        type="button"
                        @click="categoriesOpen = !categoriesOpen"
                        class="px-4 py-2 text-[var(--color-light-text)] hover:text-white"
                        aria-label="Toggle categories"
                        :aria-expanded="categoriesOpen.toString()"
                    >
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': categoriesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>

                <div x-show="categoriesOpen" x-transition class="pb-2" style="display: none;">
                    @foreach ($navigationCategories as $category)
                        <a
                            href="{{ route('products.category', $category->slug) }}"
                            class="block py-2 ps-8 text-sm text-[var(--color-light-text)] hover:text-white hover:bg-[var(--color-card-hover)]"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                {{ __('Orders') }}
            </x-responsive-nav-link>
        </div>

        @auth
            {{-- Responsive Account Options --}}
            <div class="pt-4 pb-1 border-t border-[var(--color-border)]">
                <div class="px-4">
                    <div class="font-medium text-base text-[var(--color-light-text)]">
                        {{ Auth::user()->name }}
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link
                            :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                        >
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth

        @guest
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('login')">
                    Log In
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('register')">
                    Register
                </x-responsive-nav-link>
            </div>
        @endguest
    </div>
</nav>