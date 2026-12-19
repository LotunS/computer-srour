<x-guest-layout>
    <div class="mb-8">
        <p class="store-eyebrow">SECURITY CHECK</p>
        <h1 class="text-2xl font-bold text-white mt-2">Confirm Password</h1>
        <p class="text-sm text-[#b8c1bd] mt-3">
            This is a secure area. Please confirm your password before continuing.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <label for="password" class="store-label-light">Password</label>
            <input id="password" name="password" type="password" class="store-input mt-2 w-full" required
                autocomplete="current-password" placeholder="Enter your password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="store-btn w-full justify-center py-3 rounded-lg font-semibold">
            Confirm Password
        </button>
    </form>
</x-guest-layout>