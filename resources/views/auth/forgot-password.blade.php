<x-guest-layout>
    <div class="mb-8">
        <p class="store-eyebrow">ACCOUNT RECOVERY</p>
        <h1 class="text-2xl font-bold text-white mt-2">Forgot Password?</h1>
        <p class="text-sm text-[#b8c1bd] mt-3">
            Enter your email address and we'll send you a password reset link.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="store-label-light">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="store-input mt-2 w-full"
                required autofocus autocomplete="username" placeholder="Enter your email">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="store-btn w-full justify-center py-3 rounded-lg font-semibold">
            Send Reset Link
        </button>
    </form>

    <div class="border-t border-[#46534f] mt-7 pt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm text-[#91b5a9] hover:text-white">
            Back to Login
        </a>
    </div>
</x-guest-layout>