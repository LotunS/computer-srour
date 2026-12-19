<section>
    <header>
        <h2 class="text-xl font-semibold text-white">
            Update Password
        </h2>

        <p class="mt-2 text-sm text-[#b8c1bd]">
            Ensure your account is using a strong password to stay secure.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-7 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="store-label-light">
                Current Password
            </label>

            <input id="update_password_current_password" name="current_password" type="password"
                class="store-input mt-2 w-full" autocomplete="current-password">

            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="store-label-light">
                New Password
            </label>

            <input id="update_password_password" name="password" type="password" class="store-input mt-2 w-full"
                autocomplete="new-password">

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="store-label-light">
                Confirm New Password
            </label>

            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="store-input mt-2 w-full" autocomplete="new-password">

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="store-btn px-6 py-3 rounded-lg font-semibold">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#91b5a9]">
                    Saved.
                </p>
            @endif
        </div>
    </form>
</section>