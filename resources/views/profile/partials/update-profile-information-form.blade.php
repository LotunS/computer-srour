<section>
    <header>
        <h2 class="text-xl font-semibold text-white">
            Profile Information
        </h2>

        <p class="mt-2 text-sm text-[#b8c1bd]">
            Update your account's profile information and email address.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ Auth::user()->is_admin ? route('admin.profile.update') : route('profile.update') }}"
        class="mt-7 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="store-label-light">Name</label>

            <input id="name" name="name" type="text" class="store-input mt-2 w-full"
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="store-label-light">Email Address</label>

            <input id="email" name="email" type="email" class="store-input mt-2 w-full"
                value="{{ old('email', $user->email) }}" required autocomplete="username">

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-4">
                    <p class="text-sm text-[#b8c1bd]">
                        Your email address is not verified.
                    </p>

                    <button form="send-verification"
                        class="mt-2 text-sm text-[#91b5a9] hover:text-white underline transition">
                        Resend verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-[#91b5a9]">
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="store-btn px-6 py-3 rounded-lg font-semibold">
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#91b5a9]">
                    Saved.
                </p>
            @endif
        </div>
    </form>
</section>