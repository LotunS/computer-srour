<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">ADMINISTRATION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Add Category
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Create a new category for your product catalog.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">
            <div class="admin-card p-6 sm:p-8">
                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-red-300">
                        <p class="font-semibold">Please correct the following errors:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-7">
                    @include('admin.categories._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>