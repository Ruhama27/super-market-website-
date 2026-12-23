@component('admin.layout', ['title' => 'Edit Category — Hulu Mart Admin', 'heading' => 'Edit Category'])
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; Back to Categories
        </a>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-4 space-y-5 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8">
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
