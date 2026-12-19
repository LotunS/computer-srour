<x-app-layout>
    <x-slot name="header">
        <section class="bg-[var(--color-charcoal)] py-12">
            <div class="max-w-7xl mx-auto px-6">
                <p class="store-eyebrow">ADMINISTRATION</p>

                <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white">
                    Categories
                </h1>

                <p class="mt-3 text-[var(--color-light-text)]">
                    Organize and manage your product categories.
                </p>
            </div>
        </section>
    </x-slot>

    <div class="min-h-screen bg-[var(--color-background)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            @foreach (['success', 'error'] as $type)
                @if (session($type))
                    <div class="rounded-xl border border-[var(--color-border)] bg-[var(--color-card)] px-5 py-4 text-sm {{ $type === 'success' ? 'admin-accent-light' : 'text-red-300' }}">
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            <div class="flex justify-end">
                <a href="{{ route('admin.categories.create') }}" class="store-btn inline-flex items-center rounded-lg px-5 py-3 text-sm font-semibold transition">
                    + Add Category
                </a>
            </div>

            <div class="admin-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[var(--color-border)] bg-[var(--color-charcoal)] text-[var(--color-light-text)]">
                            <tr>
                                <th class="px-6 py-4 font-medium">Category</th>
                                <th class="px-6 py-4 font-medium">Slug</th>
                                <th class="px-6 py-4 font-medium">Products</th>
                                <th class="px-6 py-4 text-right font-medium">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[var(--color-border)]">
                            @forelse ($categories as $category)
                                <tr class="transition hover:bg-[var(--color-card-hover)]">
                                    <td class="px-6 py-5 font-semibold text-[var(--color-light-text)]">
                                        {{ $category->name }}
                                    </td>

                                    <td class="px-6 py-5 store-muted">
                                        {{ $category->slug }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="rounded-full bg-[var(--color-charcoal)] px-3 py-1 text-xs font-medium admin-accent-light">
                                            {{ $category->products_count }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-4">
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                                class="text-sm font-medium admin-accent-light transition hover:text-white">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="{{ route('admin.categories.destroy', $category) }}"
                                                onsubmit="return confirm('Delete this category?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="text-sm font-medium text-red-400 transition hover:text-red-300">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <p class="font-medium text-[var(--color-light-text)]">No categories found.</p>
                                        <p class="mt-2 text-sm store-muted">
                                            Create your first category to organize your products.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-app-layout>