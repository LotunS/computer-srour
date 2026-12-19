
<section class="space-y-6">
    <header>
        <h2 class="text-xl font-semibold text-[var(--color-charcoal)]">
            Delete Account
        </h2>

        <p class="mt-2 text-sm text-[var(--color-muted)]">
            Permanently delete your account and all associated data.
            This action cannot be undone.
        </p>
    </header>

    <button
        type="button"
        x-data
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-5 py-3 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form
            method="post"
            action="{{ Auth::user()->is_admin ? route('admin.profile.destroy') : route('profile.destroy') }}"
            class="p-6 bg-[var(--color-card)] rounded-lg">

            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-white">
                Are you sure you want to delete your account?
            </h2>

            <p class="mt-3 text-sm text-[var(--color-light-text)]">
                Your account and all associated data will be permanently deleted.
                Enter your password to confirm.
            </p>

            <div class="mt-6">
                <label for="password" class="store-label-light">
                    Password
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="store-input mt-2 w-full"
                    placeholder="Enter your password"
                    autocomplete="current-password">

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-7 flex justify-end gap-3">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-5 py-2.5 rounded-lg border border-[var(--color-border)] text-[var(--color-light-text)] hover:bg-[var(--color-card-hover)] transition">
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                    Delete Account
                </button>
            </div>
        </form>
    </x-modal>
</section>
