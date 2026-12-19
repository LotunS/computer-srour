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

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data"
        class="space-y-7">
        @csrf
        @method($method)

        <div>
            <label for="name" class="admin-muted mb-2 block text-sm font-medium">
                Product Name
            </label>
            <input
                id="name"
                name="name"
                required
                value="{{ old('name', $product?->name) }}"
                class="store-input w-full"
                placeholder="Enter product name"
            >
            @error('name')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="admin-muted mb-2 block text-sm font-medium">
                Category
            </label>
            <select id="category_id" name="category_id" required
                class="store-input w-full">
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $product?->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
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
                class="store-input w-full"
                placeholder="Describe the product..."
            >{{ old('description', $product?->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="price" class="admin-muted mb-2 block text-sm font-medium">
                    Price ($)
                </label>
                <input
                    id="price"
                    name="price"
                    type="number"
                    step="0.01"
                    min="0"
                    required
                    value="{{ old('price', $product?->price) }}"
                    class="store-input w-full"
                    placeholder="0.00"
                >
                @error('price')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            @if (!$product?->exists)
                <div>
                    <label for="stock" class="admin-muted mb-2 block text-sm font-medium">
                        Initial Stock
                    </label>
                    <input
                        id="stock"
                        name="stock"
                        type="number"
                        min="0"
                        required
                        value="{{ old('stock', 0) }}"
                        class="store-input w-full"
                        placeholder="0"
                    >
                    @error('stock')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            @endif
        </div>

        <div>
            <label for="image" class="admin-muted mb-2 block text-sm font-medium">
                Product Image
            </label>

            <input
                id="image"
                name="image"
                type="file"
                accept="image/*"
                class="store-input w-full file:mr-4 file:rounded-md file:border-0 file:bg-[var(--color-accent)] file:px-4 file:py-2 file:text-sm file:font-medium file:text-[var(--color-charcoal)]"
            >

            @error('image')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror

            @if ($product?->image)
                <div class="mt-5">
                    <p class="admin-muted mb-3 text-sm">Current Image</p>
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                        alt="{{ $product->name }}"
                        class="h-36 w-36 rounded-xl border border-[var(--color-border)] object-cover"
                    >
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-[var(--color-border)] bg-[var(--color-charcoal)] p-4">
            <label for="is_active" class="flex cursor-pointer items-center gap-3">
                <input
                    id="is_active"
                    name="is_active"
                    type="checkbox"
                    value="1"
                    @checked(old('is_active', $product?->is_active ?? true))
                    class="rounded border-[var(--color-border)] bg-[var(--color-card)] text-[var(--color-accent)] focus:ring-[var(--color-accent-light)]"
                >

                <span>
                    <span class="block text-sm font-medium text-[var(--color-light-text)]">
                        Active Product
                    </span>
                    <span class="admin-muted mt-1 block text-xs">
                        Make this product visible in the customer store.
                    </span>
                </span>
            </label>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-[var(--color-border)] pt-6 sm:flex-row sm:justify-end">
            <a
                href="{{ route('admin.products.index') }}"
                class="store-btn-secondary inline-flex items-center justify-center rounded-lg px-5 py-3 text-sm font-medium"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="store-btn inline-flex items-center justify-center rounded-lg px-6 py-3 text-sm font-semibold"
            >
                Save Product
            </button>
        </div>
    </form>
</div>