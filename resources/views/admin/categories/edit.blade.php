@component('admin.layout', ['title' => 'Edit Category — Hulu Mart Admin', 'heading' => 'Edit Category'])
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; Back to Categories
        </a>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="mt-4 space-y-5 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-brand-black">Category Name *</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $category->name) }}"
                    required
                    class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
                >
                @error('name')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-brand-black">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
                >{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold text-brand-black">Card Background Image</label>
                @if ($category->image)
                    <div class="mt-2 mb-3 flex items-center gap-4">
                        <img
                            src="{{ Storage::url($category->image) }}"
                            alt="{{ $category->name }}"
                            class="h-20 w-28 rounded-xl border border-brand-border object-cover"
                        >
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-700">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-600">
                            <span>Reset to default image</span>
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

            <label class="inline-flex cursor-pointer items-center gap-2.5">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="h-4 w-4 rounded border-gray-300 text-brand-green focus:ring-brand-green">
                <span class="text-sm font-semibold text-brand-black">Visible on storefront</span>
            </label>

            <div class="flex items-center justify-end gap-3 border-t border-brand-border pt-5">
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Update Category</button>
            </div>
        </form>
    </div>
@endcomponent
