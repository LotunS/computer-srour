<x-guest-layout>
    <div class="mb-8">
        <p class="store-eyebrow">ONE LAST STEP</p>
        <h1 class="text-2xl font-bold text-white mt-2">Verify Your Email</h1>
        <p class="text-sm text-[var(--color-light-text)] mt-3">
            Thanks for signing up! Please verify your email address by clicking the link we sent you.
            If you didn't receive it, you can request another.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-lg bg-[var(--color-card)] border border-[var(--color-accent)] p-4">
            <p class="text-sm text-[var(--color-accent-light)]">
                A new verification link has been sent to your email address.
            </p>
        </div>
    @endif

    <div class="space-y-5">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="store-btn w-full justify-center py-3 rounded-lg font-semibold">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="w-full text-sm text-[var(--color-light-text)] hover:text-white transition">
                Log Out
            </button>
        </form>
    </div>
</x-guest-layout>