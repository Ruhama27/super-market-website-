<x-storefront-layout>
    <x-slot:title>{{ $activeCategory ? __($activeCategory->name) : __('Categories') }} — Hulu Mart</x-slot:title>

    {{-- Categories Grid --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Browse Aisles') }}</p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                    {{ __('Browse by Category') }}
                </h1>
            </div>

            @if ($search !== '' || $activeCategory)
                <a
                    href="{{ route('categories.index') }}"
                    class="btn-secondary shrink-0 self-start px-5 py-2 text-xs sm:self-auto"
                >
                    {{ __('Clear Search') }}
                </a>
            @endif
        </div>

        @if ($categories->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center">
                <p class="text-sm text-brand-muted">{{ __('No active categories available right now.') }}</p>
            </div>
        @else
            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                    <x-category-card :category="$category" :delay="$loop->index * 50" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Category Products / Search Results --}}
    @if ($products->isNotEmpty() || $search !== '' || $activeCategory)
        <section id="category-products" class="border-t border-brand-border bg-white py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-green">
                            {{ $search !== '' ? __('Search Results') : ($activeCategory ? __($activeCategory->name) : __('Browse Aisles')) }}
                        </p>
                        <h2 class="mt-1 break-words text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                            {{ $search !== '' ? __('Search Results') . ': "' . $search . '"' : ($activeCategory ? __($activeCategory->name) : __('Featured Products')) }}
                        </h2>
                    </div>

                    <a
                        href="{{ route('categories.index') }}"
                        class="btn-secondary shrink-0 self-start px-5 py-2 text-xs sm:self-auto"
                    >
                        {{ __('Clear Search') }}
                    </a>
                </div>

                @if ($products->isEmpty())
                    <div class="mt-8 flex flex-col items-center justify-center rounded-2xl border border-dashed border-gray-300 bg-brand-light px-6 py-12 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-brand-green shadow-card">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                            </svg>
                        </span>
                        <p class="mt-4 text-base font-bold text-brand-black">{{ __('No matching products found') }}</p>
                        <p class="mt-1 max-w-md text-sm text-brand-muted">{{ __('Try a different keyword or browse our categories above.') }}</p>
                        <a href="{{ route('categories.index') }}" class="btn-primary mt-5">
                            {{ __('Clear Search') }}
                        </a>
                    </div>
                @else
                    <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif
</x-storefront-layout>
