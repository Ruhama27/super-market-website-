@component('admin.layout', ['title' => 'Add Category — Hulu Mart Admin', 'heading' => 'Add Category'])
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; Back to Categories
        </a>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-4 space-y-5 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-brand-black">Category Name *</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    class="mt-1.5 block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
                    placeholder="e.g. Beverages"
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
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2.5">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="h-4 w-4 rounded border-gray-300 text-brand-green focus:ring-brand-green">
                <span class="text-sm font-semibold text-brand-black">Visible on storefront</span>
            </label>

            <div class="flex items-center justify-end gap-3 border-t border-brand-border pt-5">
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Save Category</button>
            </div>
        </form>
    </div>
@endcomponent
