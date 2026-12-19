@props(['product'])

@php
    $inStock = $product->stock > 0;
    $lowStock = $product->stock > 0 && $product->stock <= 5;
@endphp

<article
    data-tilt="3.5"
    class="tilt-card group flex h-full flex-col overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card hover:border-brand-green/50 hover:shadow-card-hover"
>
    {{-- Product Image or Friendly Missing-Image Placeholder --}}
    <a
        href="{{ route('products.show', $product) }}"
        class="relative block aspect-[4/3] w-full cursor-pointer overflow-hidden bg-brand-light focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand-green"
    >
        @if ($product->image_path)
            <img
                src="{{ Storage::url($product->image_path) }}"
                alt="{{ $product->name }}"
                width="800"
                height="600"
                loading="lazy"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.06]"
            >
        @else
            <div class="flex h-full w-full flex-col items-center justify-center bg-brand-light p-6 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-brand-green shadow-card ring-1 ring-brand-border">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </span>
                <span class="mt-2.5 text-xs font-semibold text-brand-muted">
                    {{ __('Image coming soon') }}
                </span>
            </div>
        @endif

        {{-- Stock Status Badge --}}
        <div class="absolute left-3 top-3">
            @if (! $inStock)
                <span class="inline-flex items-center rounded-full bg-brand-black/85 px-2.5 py-1 text-xs font-semibold text-white">
                    {{ __('Out of Stock') }}
                </span>
            @elseif ($lowStock)
                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">
                    {{ __('Low Stock') }} ({{ $product->stock }})
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-white/95 px-2.5 py-1 text-xs font-semibold text-brand-dark shadow-sm">
                    {{ __('In Stock') }}
                </span>
            @endif
        </div>
    </a>

    {{-- Scannable Card Body: Name -> Price (ETB) -> One Clear Action --}}
    <div class="flex flex-1 flex-col justify-between p-4 sm:p-5">
        <div class="min-w-0">
            @if ($product->category)
                <p class="text-xs font-semibold text-brand-green">
                    {{ __($product->category->name) }}
                </p>
            @endif

            <h3 class="mt-1 break-words text-base font-bold leading-snug text-brand-black">
                <a href="{{ route('products.show', $product) }}" class="cursor-pointer transition hover:text-brand-green">
                    {{ $product->name }}
                </a>
            </h3>
        </div>

        <div class="mt-4 border-t border-brand-border pt-3.5">
            <div class="flex items-baseline justify-between gap-2">
                <span class="text-lg font-extrabold tabular-nums text-brand-black">
                    ETB {{ number_format((float) $product->price, 2) }}
                </span>
                @if ($inStock)
                    <span class="whitespace-nowrap text-xs font-medium tabular-nums text-brand-muted">
                        {{ $product->stock }} {{ __('available') }}
                    </span>
                @endif
            </div>

            <div class="mt-3.5">
                <a
                    href="{{ route('products.show', $product) }}"
                    class="btn-primary w-full"
                >
                    {{ __('View Details') }}
                </a>
            </div>
        </div>
    </div>
</article>
