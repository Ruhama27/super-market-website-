@props(['product' => null, 'categories'])

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-semibold text-brand-black">Product Name *</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $product?->name) }}"
            required
            class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
            placeholder="e.g. Fresh Pasteurized Milk (1 L)"
        >
        @error('name')
            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-semibold text-brand-black">Category *</label>
        <select
            id="category_id"
            name="category_id"
            required
            class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
        >
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price" class="block text-sm font-semibold text-brand-black">Price (ETB) *</label>
        <input
            id="price"
            name="price"
            type="number"
            step="0.01"
            min="0"
            value="{{ old('price', $product?->price) }}"
            required
            class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm tabular-nums focus:border-brand-green focus:ring-brand-green"
            placeholder="0.00"
        >
        @error('price')
            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="block text-sm font-semibold text-brand-black">Stock Quantity *</label>
        <input
            id="stock"
            name="stock"
            type="number"
            min="0"
            step="1"
            value="{{ old('stock', $product?->stock ?? 10) }}"
            required
            class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm tabular-nums focus:border-brand-green focus:ring-brand-green"
        >
        @error('stock')
            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-end pb-2">
        <label class="inline-flex cursor-pointer items-center gap-2.5">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $product?->is_active ?? true))
                class="h-4 w-4 rounded border-gray-300 text-brand-green focus:ring-brand-green"
            >
            <span class="text-sm font-semibold text-brand-black">Visible on storefront</span>
        </label>
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-semibold text-brand-black">Description</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
            placeholder="Optional details about size, brand, or origin..."
        >{{ old('description', $product?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="image" class="block text-sm font-semibold text-brand-black">Product Image</label>
        @if ($product?->image_path)
            <div class="mt-2 mb-3 flex items-center gap-4">
                <img
                    src="{{ Storage::url($product->image_path) }}"
                    alt="{{ $product->name }}"
                    class="h-20 w-20 rounded-xl border border-brand-border object-cover"
                >
                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-700">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-600">
                    <span>Remove current image</span>
                </label>
            </div>
        @endif
        <input
            id="image"
            name="image"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            class="mt-1.5 block w-full rounded-xl border border-gray-300 bg-white p-2 text-sm text-brand-muted file:mr-4 file:rounded-lg file:border-0 file:bg-brand-soft file:px-4 file:py-2 file:text-xs file:font-bold file:text-brand-dark hover:file:bg-brand-green hover:file:text-white"
        >
        <p class="mt-1 text-xs text-brand-muted">JPG, PNG, or WebP up to 4 MB.</p>
        @error('image')
            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
