@props(['product'])

@php
    $inStock = $product->stock > 0;
    $lowStock = $product->stock > 0 && $product->stock <= 5;
@endphp

<article class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-green/50 hover:shadow-lg">
    {{-- Product Image or Visual Placeholder --}}
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/3] w-full overflow-hidden bg-brand-light">
        @if ($product->image_path)
            <img
                src="{{ Storage::url($product->image_path) }}"
                alt="{{ $product->name }}"
                width="800"
                height="600"
                loading="lazy"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
            >
        @else
            <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-brand-light to-white p-6 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-brand-green shadow-sm ring-1 ring-gray-200">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </span>
                <span class="mt-2.5 text-[11px] font-semibold uppercase tracking-wider text-brand-secondary">
                    {{ $product->category?->name ?? 'Hulu Mart' }}
                </span>
            </div>
        @endif

        {{-- Stock badge --}}
        <div class="absolute left-3 top-3">
            @if (! $inStock)
                <span class="inline-flex items-center rounded-full bg-gray-900/80 px-2.5 py-1 text-[11px] font-semibold text-white">
                    {{ __('Out of Stock') }}
                </span>
            @elseif ($lowStock)
                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-800">
                    {{ __('Low Stock') }} ({{ $product->stock }})
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-brand-dark shadow-sm">
                    {{ __('In Stock') }}
                </span>
            @endif
        </div>
    </a>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col justify-between p-5">
        <div>
            @if ($product->category)
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">
                    {{ __($product->category->name) }}
                </p>
            @endif

            <h3 class="mt-1 text-base font-bold leading-snug text-brand-black">
                <a href="{{ route('products.show', $product) }}" class="transition hover:text-brand-green">
                    {{ $product->name }}
                </a>
            </h3>

            @if ($product->description)
                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-brand-secondary">
                    {{ $product->description }}
                </p>
            @endif
        </div>

        <div class="mt-4 pt-3 border-t border-gray-100">
            <div class="flex items-baseline justify-between">
                <span class="text-lg font-extrabold text-brand-black">
                    ETB {{ number_format((float) $product->price, 2) }}
                </span>
                @if ($inStock)
                    <span class="text-xs text-brand-secondary">{{ $product->stock }} {{ __('available') }}</span>
                @endif
            </div>

            <div class="mt-3">
                <a
                    href="{{ route('products.show', $product) }}"
                    class="inline-flex w-full items-center justify-center rounded-full bg-brand-green px-4 py-2.5 text-xs font-semibold text-white transition duration-200 hover:bg-brand-dark active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-brand-green"
                >
                    {{ __('View Details') }}
                </a>
            </div>
        </div>
    </div>
</article>
