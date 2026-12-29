@props(['category', 'delay' => 0])

@php
    $backgroundImages = [
        'beverages' => 'images/stack-beverages.jpg',
        'cleaning' => 'images/about-story-shelves.jpg',
        'dairy' => 'images/gallery-bakery-dairy.jpg',
        'general' => 'images/stack-personal-care.jpg',
        'pastina' => 'images/about-shelves.jpg',
        'pantry-grains' => 'images/stack-pantry.jpg',
    ];

    $imageUrl = $category->image
        ? Storage::url($category->image)
        : asset($backgroundImages[$category->slug] ?? 'images/hero-storefront.jpg');
@endphp

<a
    href="{{ route('categories.index', ['category' => $category->slug]) }}#category-products"
    style="--card-delay: {{ (int) $delay }}ms;"
    class="cat-card-reveal group relative flex min-h-[190px] cursor-pointer flex-col justify-between overflow-hidden rounded-2xl border border-brand-border bg-brand-dark p-4 shadow-card transition duration-200 hover:-translate-y-1 hover:border-brand-green hover:shadow-card-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2 sm:min-h-[210px] sm:p-5"
>
    {{-- Full-bleed Category Background Photo --}}
    <img
        src="{{ $imageUrl }}"
        alt=""
        loading="lazy"
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 h-full w-full object-cover transition duration-500 ease-out group-hover:scale-105"
    >

    {{-- Readability Scrim --}}
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/85 via-black/45 to-black/15 transition duration-300 group-hover:from-brand-dark/90 group-hover:via-black/50"
    ></div>

    <div class="relative z-10 flex items-start justify-between gap-2">
        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/90 text-brand-green shadow-sm backdrop-blur-sm transition duration-300 group-hover:scale-105 group-hover:bg-white">
            @switch($category->slug)
                @case('beverages')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10l-1.2 12a1.8 1.8 0 01-1.8 1.6h-4a1.8 1.8 0 01-1.8-1.6L7 8zM12 8l2-5h2.5" />
                    </svg>
                    @break
                @case('cleaning')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                    </svg>
                    @break
                @case('dairy')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6v3l2 3v11a2 2 0 01-2 2H9a2 2 0 01-2-2V9l2-3V3zM7 13h10" />
                    </svg>
                    @break
                @case('pastina')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16a8 8 0 01-16 0zM7 12c1-3 3-5 5-5s4 2 5 5" />
                    </svg>
                    @break
                @case('pantry-grains')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <rect x="6" y="7" width="12" height="14" rx="2.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 4h7v3h-7V4zM9 12h6" />
                    </svg>
                    @break
                @default
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1.5 1.5 0 01-1.5 1.5h-15A1.5 1.5 0 013 20v-9.5z" />
                    </svg>
            @endswitch
        </span>

        @if (isset($category->products_count))
            <span class="shrink-0 whitespace-nowrap rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold tabular-nums text-brand-dark shadow-sm backdrop-blur-sm">
                {{ $category->products_count }}
            </span>
        @endif
    </div>

    <div class="relative z-10 mt-10 min-w-0">
        <h3 class="break-words text-base font-extrabold leading-snug text-white drop-shadow-sm sm:text-lg">
            {{ __($category->name) }}
        </h3>
        @if ($category->description)
            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-white/90">
                {{ $category->description }}
            </p>
        @endif
    </div>
</a>
