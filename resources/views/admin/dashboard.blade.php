@component('admin.layout', ['title' => 'Dashboard — Hulu Mart Admin', 'heading' => 'Dashboard'])
    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
        <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-card">
            <p class="text-xs font-semibold text-brand-muted">Total Products</p>
            <p class="mt-2 text-2xl font-extrabold tabular-nums text-brand-black">{{ $stats['total_products'] }}</p>
        </div>
        <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-card">
            <p class="text-xs font-semibold text-brand-muted">Active Products</p>
            <p class="mt-2 text-2xl font-extrabold tabular-nums text-brand-green">{{ $stats['active_products'] }}</p>
        </div>
        <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-card">
            <p class="text-xs font-semibold text-brand-muted">Low Stock (&le;5)</p>
            <p class="mt-2 text-2xl font-extrabold tabular-nums text-amber-600">{{ $stats['low_stock'] }}</p>
        </div>
        <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-card">
            <p class="text-xs font-semibold text-brand-muted">Out of Stock</p>
            <p class="mt-2 text-2xl font-extrabold tabular-nums text-red-600">{{ $stats['out_of_stock'] }}</p>
        </div>
        <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-card">
            <p class="text-xs font-semibold text-brand-muted">Categories</p>
            <p class="mt-2 text-2xl font-extrabold tabular-nums text-brand-black">{{ $stats['categories'] }}</p>
        </div>
        <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-card">
            <p class="text-xs font-semibold text-brand-muted">Unread Messages</p>
            <p class="mt-2 text-2xl font-extrabold tabular-nums text-brand-green">{{ $stats['unread_messages'] }}</p>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('admin.products.create') }}" class="btn-primary">
            + Add New Product
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
            Manage Products &amp; Prices
        </a>
        <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
            Manage Categories
        </a>
        <a href="{{ route('admin.images.index') }}" class="btn-secondary">
            Manage Site Images
        </a>
        <a href="{{ route('admin.messages.index') }}" class="btn-secondary">
            View Messages
        </a>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- Recently Updated Products --}}
        <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card lg:col-span-7">
            <div class="flex items-center justify-between border-b border-brand-border px-5 py-4">
                <h2 class="text-base font-extrabold text-brand-black">Recently Updated Products</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">View all &rarr;</a>
            </div>

            @if ($recentProducts->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-sm font-semibold text-brand-black">No products yet</p>
                    <p class="mt-1 text-xs text-brand-muted">Add your first product to make it appear under its category on the storefront.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn-primary mt-4 text-xs">+ Add First Product</a>
                </div>
            @else
                <div class="divide-y divide-brand-border">
                    @foreach ($recentProducts as $product)
                        <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-brand-black">{{ $product->name }}</p>
                                <p class="text-xs text-brand-muted">{{ $product->category?->name ?? 'Uncategorized' }} &bull; Stock: {{ $product->stock }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                <span class="text-sm font-extrabold tabular-nums text-brand-black">ETB {{ number_format((float) $product->price, 2) }}</span>
                                <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-brand-border px-2.5 py-1 text-xs font-semibold text-brand-green hover:bg-brand-soft">
                                    Edit
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Low Stock & Messages --}}
        <div class="space-y-6 lg:col-span-5">
            <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card">
                <div class="flex items-center justify-between border-b border-brand-border px-5 py-4">
                    <h2 class="text-base font-extrabold text-brand-black">Low / Out of Stock</h2>
                    <a href="{{ route('admin.products.index', ['status' => 'low_stock']) }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">Filter &rarr;</a>
                </div>

                @if ($lowStockProducts->isEmpty())
                    <p class="p-5 text-sm text-brand-muted">All products are well stocked.</p>
                @else
                    <div class="divide-y divide-brand-border">
                        @foreach ($lowStockProducts as $product)
                            <div class="flex items-center justify-between gap-3 px-5 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-brand-black">{{ $product->name }}</p>
                                    <p class="text-xs text-brand-muted">{{ $product->category?->name }}</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold {{ $product->stock <= 0 ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $product->stock }} left
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card">
                <div class="flex items-center justify-between border-b border-brand-border px-5 py-4">
                    <h2 class="text-base font-extrabold text-brand-black">Recent Messages</h2>
                    <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">View all &rarr;</a>
                </div>

                @if ($recentMessages->isEmpty())
                    <p class="p-5 text-sm text-brand-muted">No contact messages yet.</p>
                @else
                    <div class="divide-y divide-brand-border">
                        @foreach ($recentMessages as $msg)
                            <a href="{{ route('admin.messages.show', $msg) }}" class="block px-5 py-3 transition hover:bg-brand-light">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-sm font-bold text-brand-black">{{ $msg->subject }}</p>
                                    @if ($msg->read_at === null)
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-brand-green" aria-label="Unread"></span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-brand-muted">{{ $msg->name }} &bull; {{ $msg->created_at?->diffForHumans() }}</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endcomponent
