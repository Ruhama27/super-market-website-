@component('admin.layout', ['title' => 'Categories — Hulu Mart Admin', 'heading' => 'Categories'])
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-brand-muted">Manage the aisles shown on the Hulu Mart homepage.</p>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary shrink-0">
            + Add Category
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card">
        @if ($categories->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-bold text-brand-black">No categories yet</p>
                <a href="{{ route('admin.categories.create') }}" class="btn-primary mt-4">+ Add First Category</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-brand-border text-left text-sm">
                    <thead class="bg-brand-light text-xs font-bold uppercase tracking-wider text-brand-muted">
                        <tr>
                            <th class="px-5 py-3.5">Name</th>
                            <th class="px-4 py-3.5">Slug</th>
                            <th class="px-4 py-3.5">Products</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach ($categories as $category)
                            <tr class="transition hover:bg-brand-light/50">
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-brand-black">{{ $category->name }}</p>
                                    @if ($category->description)
                                        <p class="mt-0.5 line-clamp-1 text-xs text-brand-muted">{{ $category->description }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-xs text-brand-muted">{{ $category->slug }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-bold tabular-nums text-brand-black">
                                    <a href="{{ route('admin.products.index', ['category_id' => $category->id]) }}" class="text-brand-green hover:underline">
                                        {{ $category->products_count }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <form method="POST" action="{{ route('admin.categories.toggle', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-full px-2.5 py-1 text-xs font-bold transition {{ $category->is_active ? 'bg-brand-soft text-brand-dark hover:bg-brand-green hover:text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                                        >
                                            {{ $category->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg border border-brand-border px-3 py-1.5 text-xs font-semibold text-brand-green hover:bg-brand-soft">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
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

            @if ($categories->hasPages())
                <div class="border-t border-brand-border px-5 py-4">
                    {{ $categories->links() }}
                </div>
            @endif
        @endif
    </div>
@endcomponent
