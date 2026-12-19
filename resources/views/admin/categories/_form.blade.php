@csrf

<div>
    <label for="name" class="admin-muted mb-2 block text-sm font-medium">
        Category Name
    </label>

    <input
        id="name"
        name="name"
        type="text"
        required
        value="{{ old('name', $category->name) }}"
        placeholder="Enter category name"
        class="store-input w-full"
    >

    @error('name')
        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="admin-muted mb-2 block text-sm font-medium">
        Description
    </label>

    <textarea
        id="description"
        name="description"
        rows="5"
        placeholder="Describe this category..."
        class="store-input w-full"
    >{{ old('description', $category->description) }}</textarea>

    @error('description')
        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-col-reverse gap-3 border-t border-[var(--color-border)] pt-6 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.categories.index') }}"
        class="store-btn-secondary inline-flex items-center justify-center rounded-lg px-5 py-3 text-sm font-medium transition">
        Cancel
    </a>

    <button type="submit" class="store-btn inline-flex items-center justify-center rounded-lg px-6 py-3 text-sm font-semibold transition">
        Save Category
    </button>
</div>