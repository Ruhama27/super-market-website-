@component('admin.layout', ['title' => 'Products — Hulu Mart Admin', 'heading' => 'Products'])
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-brand-muted">Add new items, update ETB prices, manage stock, upload images, or hide products.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-primary shrink-0">
            + Add New Product
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.products.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-brand-border bg-white p-4 shadow-card sm:grid-cols-12">
        <div class="sm:col-span-5">
            <label for="q" class="sr-only">Search products</label>
            <input
                id="q"
                name="q"
                type="search"
                value="{{ $search }}"
                placeholder="Search by product name or description..."
                class="block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
            >
        </div>

        <div class="sm:col-span-3">
            <label for="category_id" class="sr-only">Category</label>
            <select
                id="category_id"
                name="category_id"
                class="block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
            >
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="status" class="sr-only">Status</label>
            <select
                id="status"
                name="status"
                class="block w-full rounded-xl border-gray-300 text-sm focus:border-brand-green focus:ring-brand-green"
            >
                <option value="">All Status</option>
                <option value="active" @selected($selectedStatus === 'active')>Active</option>
                <option value="inactive" @selected($selectedStatus === 'inactive')>Hidden</option>
                <option value="low_stock" @selected($selectedStatus === 'low_stock')>Low Stock</option>
                <option value="out_of_stock" @selected($selectedStatus === 'out_of_stock')>Out of Stock</option>
            </select>
        </div>

        <div class="flex gap-2 sm:col-span-2">
            <button type="submit" class="btn-primary flex-1 px-3 py-2 text-xs">Filter</button>
            @if ($search !== '' || filled($selectedCategoryId) || filled($selectedStatus))
                <a href="{{ route('admin.products.index') }}" class="btn-secondary px-3 py-2 text-xs">Reset</a>
            @endif
        </div>
    </form>

    {{-- Products Table --}}
    <div class="mt-6 overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card">
        @if ($products->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-bold text-brand-black">No products found</p>
                <p class="mt-1 text-sm text-brand-muted">Add a product to display it under its category on the storefront.</p>
                <a href="{{ route('admin.products.create') }}" class="btn-primary mt-5">+ Add Product</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-brand-border text-left text-sm">
                    <thead class="bg-brand-light text-xs font-bold uppercase tracking-wider text-brand-muted">
                        <tr>
                            <th class="px-5 py-3.5">Product</th>
                            <th class="px-4 py-3.5">Category</th>
                            <th class="px-4 py-3.5">Price (ETB)</th>
                            <th class="px-4 py-3.5">Stock</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach ($products as $product)
                            <tr class="transition hover:bg-brand-light/50">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($product->image_path)
                                            <img
                                                src="{{ Storage::url($product->image_path) }}"
                                                alt="{{ $product->name }}"
                                                class="h-12 w-12 shrink-0 rounded-xl border border-brand-border object-cover"
                                            >
                                        @else
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-brand-border bg-brand-light text-xs font-bold text-brand-muted">
                                                No img
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-bold text-brand-black">{{ $product->name }}</p>
                                            <p class="text-xs text-brand-muted">/{{ $product->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-brand-muted">
                                    {{ $product->category?->name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-extrabold tabular-nums text-brand-black">
                                    ETB {{ number_format((float) $product->price, 2) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 tabular-nums">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $product->stock <= 0 ? 'bg-red-100 text-red-800' : ($product->stock <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-brand-soft text-brand-dark') }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-full px-2.5 py-1 text-xs font-bold transition {{ $product->is_active ? 'bg-brand-soft text-brand-dark hover:bg-brand-green hover:text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                                            title="Click to toggle visibility"
                                        >
                                            {{ $product->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-brand-border px-3 py-1.5 text-xs font-semibold text-brand-green transition hover:bg-brand-soft">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="border-t border-brand-border px-5 py-4">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>
@endcomponent
