<x-storefront-layout>
    <x-slot:title>
        {{ $activeCategory ? $activeCategory->name . ' — ' : '' }}Explore Our Products — Hulu Mart
    </x-slot:title>

    {{-- Page Header & Breadcrumb --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-brand-secondary">
                <a href="{{ route('home') }}" class="transition hover:text-brand-green">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('shop.index') }}" class="{{ $activeCategory ? 'hover:text-brand-green' : 'font-semibold text-brand-black' }}">Shop</a>
                @if ($activeCategory)
                    <span aria-hidden="true">/</span>
                    <span class="font-semibold text-brand-black">{{ $activeCategory->name }}</span>
                @endif
            </nav>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                        Explore Our Products
                    </h1>
                    <p class="mt-1.5 max-w-2xl text-sm text-brand-secondary">
                        Browse fresh Ethiopian groceries, pantry staples, drinks, and household essentials priced in ETB.
                    </p>
                </div>

                <div class="inline-flex items-center self-start rounded-full bg-brand-light px-4 py-1.5 text-xs font-bold text-brand-dark sm:self-auto">
                    {{ $products->total() }} {{ Str::plural('product', $products->total()) }} available
                </div>
            </div>
        </div>
    </section>

    {{-- Catalogue Content --}}
    <section
        x-data="{ filtersOpen: false }"
        class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
    >
        {{-- Mobile Filter & Sort Bar --}}
        <div class="mb-6 flex items-center justify-between gap-3 lg:hidden">
            <button
                type="button"
                @click="filtersOpen = !filtersOpen"
                :aria-expanded="filtersOpen.toString()"
                class="inline-flex items-center gap-2 rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-brand-black shadow-sm transition hover:border-brand-green"
            >
                <svg class="h-4 w-4 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h18M6.75 12h10.5M10.5 19.5h3" />
                </svg>
                <span x-text="filtersOpen ? 'Hide Filters' : 'Filters & Categories'"></span>
            </button>

            @if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['min_price'] !== null || $filters['max_price'] !== null || $filters['sort'] !== 'default')
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
                    Reset All
                </a>
            @endif
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Sidebar Filters --}}
            <aside
                :class="filtersOpen ? 'block' : 'hidden lg:block'"
                class="lg:col-span-3"
            >
                <form action="{{ route('shop.index') }}" method="GET" class="space-y-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    {{-- Search within catalogue --}}
                    <div>
                        <label for="shop-search" class="block text-xs font-bold uppercase tracking-wider text-brand-black">
                            Search
                        </label>
                        <input
                            id="shop-search"
                            type="search"
                            name="q"
                            value="{{ $filters['q'] }}"
                            placeholder="Product name or keyword..."
                            class="mt-2 w-full rounded-xl border border-gray-300 bg-brand-light px-3.5 py-2 text-sm text-brand-black placeholder-brand-secondary focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >
                    </div>

                    {{-- Categories --}}
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-black">Categories</p>
                        <div class="mt-2.5 space-y-1.5">
                            <label class="flex cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ $filters['category'] === '' ? 'bg-brand-light font-semibold text-brand-dark' : 'text-brand-black hover:bg-gray-50' }}">
                                <span class="flex items-center gap-2.5">
                                    <input
                                        type="radio"
                                        name="category"
                                        value=""
                                        @checked($filters['category'] === '')
                                        class="text-brand-green focus:ring-brand-green"
                                    >
                                    <span>All Products</span>
                                </span>
                            </label>

                            @foreach ($categories as $category)
                                <label class="flex cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ $filters['category'] === $category->slug ? 'bg-brand-light font-semibold text-brand-dark' : 'text-brand-black hover:bg-gray-50' }}">
                                    <span class="flex items-center gap-2.5">
                                        <input
                                            type="radio"
                                            name="category"
                                            value="{{ $category->slug }}"
                                            @checked($filters['category'] === $category->slug)
                                            class="text-brand-green focus:ring-brand-green"
                                        >
                                        <span>{{ $category->name }}</span>
                                    </span>
                                    <span class="text-xs text-brand-secondary">{{ $category->products_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Price Range (ETB) --}}
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-black">Price Range (ETB)</p>
                        <div class="mt-2.5 grid grid-cols-2 gap-2.5">
                            <div>
                                <label for="min_price" class="sr-only">Minimum price in ETB</label>
                                <input
                                    id="min_price"
                                    type="number"
                                    name="min_price"
                                    min="0"
                                    step="0.01"
                                    value="{{ $filters['min_price'] }}"
                                    placeholder="Min"
                                    class="w-full rounded-xl border border-gray-300 bg-brand-light px-3 py-2 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                                >
                            </div>
                            <div>
                                <label for="max_price" class="sr-only">Maximum price in ETB</label>
                                <input
                                    id="max_price"
                                    type="number"
                                    name="max_price"
                                    min="0"
                                    step="0.01"
                                    value="{{ $filters['max_price'] }}"
                                    placeholder="Max"
                                    class="w-full rounded-xl border border-gray-300 bg-brand-light px-3 py-2 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Sort --}}
                    <div>
                        <label for="sort" class="block text-xs font-bold uppercase tracking-wider text-brand-black">
                            Sort By
                        </label>
                        <select
                            id="sort"
                            name="sort"
                            class="mt-2 w-full rounded-xl border border-gray-300 bg-brand-light px-3.5 py-2 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >
                            <option value="default" @selected($filters['sort'] === 'default')>Default</option>
                            <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Price: High to Low</option>
                            <option value="name_asc" @selected($filters['sort'] === 'name_asc')>Name: A to Z</option>
                            <option value="newest" @selected($filters['sort'] === 'newest')>Newest First</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2 pt-2">
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-full bg-brand-green px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
                        >
                            Apply Filters
                        </button>
                        <a
                            href="{{ route('shop.index') }}"
                            class="inline-flex w-full items-center justify-center rounded-full border border-gray-300 px-5 py-2.5 text-sm font-semibold text-brand-black transition hover:border-brand-green hover:text-brand-green"
                        >
                            Reset Filters
                        </a>
                    </div>
                </form>
            </aside>

            {{-- Product Grid --}}
            <div class="lg:col-span-9">
                @if ($products->isEmpty())
                    <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center shadow-sm">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-light text-brand-green">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </span>
                        <h2 class="mt-4 text-lg font-bold text-brand-black">No products match your filters</h2>
                        <p class="mt-1 max-w-md text-sm text-brand-secondary">
                            Try adjusting your search keyword, category, or ETB price range to see more items.
                        </p>
                        <a
                            href="{{ route('shop.index') }}"
                            class="mt-6 inline-flex items-center rounded-full bg-brand-green px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-dark"
                        >
                            Reset Filters
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-10 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-sm">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>
</x-storefront-layout>
