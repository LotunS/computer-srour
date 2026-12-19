<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">ADMINISTRATION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Add Product
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Add a new product to your catalog.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">
            @include('admin.products._form', [
                'action' => route('admin.products.store'),
                'method' => 'POST',
                'product' => null,
                'categories' => $categories,
            ])
        </div>
    </div>
</x-app-layout>