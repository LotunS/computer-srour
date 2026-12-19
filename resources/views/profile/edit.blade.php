
<x-app-layout>
    <div class="min-h-screen bg-[var(--color-background)]">

        {{-- Page Header --}}
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">COMPUTER SROUR</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    My Profile
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Manage your personal information and account security.
                </p>
            </div>
        </section>

        {{-- Profile Content --}}
        <div class="store-section py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

                <div class="store-card rounded-2xl p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="store-card rounded-2xl p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="store-card rounded-2xl p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>
        </div>

    </div>
</x-app-layout>
