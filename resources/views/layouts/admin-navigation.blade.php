<nav x-data="{}" class="admin-navigation sticky top-2 z-50">
    <x-view-switcher :href="route('home')" label="Customer View" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 items-center justify-between">

            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center">
                    <x-application-logo class="h-14 w-14" />
                </a>
            </div>

            {{-- Desktop Account Dropdown --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown
                    align="right"
                    width="48"
                    contentClasses="py-1 bg-[var(--color-card)] border border-[var(--color-border)] rounded-lg shadow-xl"
                >
                    <x-slot name="trigger">
                        <button class="admin-account-trigger inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium">
                            {{ Auth::user()->name }}

                            <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('admin.profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Mobile Sidebar Toggle --}}
            <div class="lg:hidden">
                <button
                    type="button"
                    @click="$dispatch('toggle-admin-sidebar')"
                    aria-label="Open admin navigation"
                    class="admin-menu-toggle inline-flex items-center justify-center rounded-lg p-2"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>