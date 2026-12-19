<x-guest-layout>
    <div class="mb-8">
        <p class="store-eyebrow">WELCOME BACK</p>
        <h1 class="text-2xl font-bold text-white mt-2">Sign In</h1>
        <p class="text-sm text-[var(--color-light-text)] mt-2">
            Access your Computer Srour account.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="store-label-light">Email Address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                class="store-input mt-2 w-full"
                required
                autofocus
                autocomplete="username"
                placeholder="Enter your email"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="store-label-light">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                class="store-input mt-2 w-full"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            >
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-[var(--color-light-text)]">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-[var(--color-border)] bg-[var(--color-card)] text-[var(--color-accent)] focus:ring-[var(--color-accent)]"
                >
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm text-[var(--color-accent-light)] hover:text-white transition"
                >
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="store-btn w-full justify-center py-3 rounded-lg font-semibold">
            Log In
        </button>
    </form>

    <div class="border-t border-[var(--color-border)] mt-7 pt-6 text-center">
        <p class="text-sm text-[var(--color-light-text)]">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-[var(--color-accent-light)] hover:text-white font-semibold">
                Register
            </a>
        </p>
    </div>
</x-guest-layout>