<x-guest-layout>
    <div class="mb-8">
        <p class="store-eyebrow">ACCOUNT RECOVERY</p>
        <h1 class="text-2xl font-bold text-white mt-2">Reset Password</h1>
        <p class="text-sm text-[#b8c1bd] mt-2">Choose a new password for your account.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="store-label-light">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}"
                class="store-input mt-2 w-full" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="store-label-light">New Password</label>
            <input id="password" name="password" type="password" class="store-input mt-2 w-full" required
                autocomplete="new-password" placeholder="Enter your new password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="store-label-light">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                class="store-input mt-2 w-full" required autocomplete="new-password"
                placeholder="Confirm your new password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="store-btn w-full justify-center py-3 rounded-lg font-semibold">
            Reset Password
        </button>
    </form>
</x-guest-layout>