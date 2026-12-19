<x-guest-layout>
    <div class="mb-8">
        <p class="store-eyebrow">JOIN US</p>
        <h1 class="text-2xl font-bold text-white mt-2">Create Account</h1>
        <p class="text-sm text-[#b8c1bd] mt-2">Create an account to start shopping.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="store-label-light">Full Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" class="store-input mt-2 w-full" required
                autofocus autocomplete="name" placeholder="Enter your name">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="store-label-light">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="store-input mt-2 w-full"
                required autocomplete="username" placeholder="Enter your email">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="store-label-light">Password</label>
            <input id="password" name="password" type="password" class="store-input mt-2 w-full" required
                autocomplete="new-password" placeholder="Create a password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="store-label-light">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                class="store-input mt-2 w-full" required autocomplete="new-password"
                placeholder="Confirm your password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="store-btn w-full justify-center py-3 rounded-lg font-semibold">
            Create Account
        </button>
    </form>

    <div class="border-t border-[#46534f] mt-7 pt-6 text-center">
        <p class="text-sm text-[#b8c1bd]">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#91b5a9] hover:text-white font-semibold">
                Log In
            </a>
        </p>
    </div>
</x-guest-layout>