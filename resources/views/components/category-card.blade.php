@props(['category', 'delay' => 0])

<a
    href="{{ route('home', ['category' => $category->slug]) }}#featured-products"
    style="--card-delay: {{ (int) $delay }}ms;"
    class="cat-card-reveal group flex min-h-[124px] cursor-pointer flex-col justify-between rounded-2xl border border-brand-border bg-white p-4 shadow-card transition duration-200 hover:-translate-y-1 hover:border-brand-green hover:shadow-card-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2 sm:p-5"
>
    <div class="flex items-start justify-between gap-2">
        {{-- 3D-Styled Colorful Category Illustration Tile --}}
        <span class="icon-tile-3d flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl">
            @switch($category->slug)
                @case('fruits-vegetables')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <ellipse cx="16" cy="18" rx="9" ry="9.5" fill="#e11d48"/>
                        <ellipse cx="13.5" cy="15.5" rx="3" ry="4.5" fill="#fb7185" opacity="0.45"/>
                        <path d="M16 9c0-3 2.5-5 5-5-0.5 2.5-2 4.5-5 5z" fill="#1f6b3a"/>
                        <path d="M15.5 9.5c-1-2.5-3-4-5-3.5 1 2 2.5 3.5 5 3.5z" fill="#22c55e"/>
                    </svg>
                    @break
                @case('dairy-eggs')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M11 6h6l1.5 4.5V25a2 2 0 01-2 2h-5a2 2 0 01-2-2V10.5L11 6z" fill="#f8fafc" stroke="#1f6b3a" stroke-width="1.6"/>
                        <rect x="10" y="4.5" width="8" height="2.5" rx="1" fill="#1f6b3a"/>
                        <path d="M9.5 15.5h9v6.5h-9v-6.5z" fill="#bae6fd"/>
                        <ellipse cx="22.5" cy="22" rx="4" ry="5" fill="#fde68a" stroke="#d97706" stroke-width="1.4"/>
                    </svg>
                    @break
                @case('bakery')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M5 18c0-5.5 4.9-9.5 11-9.5S27 12.5 27 18v4.5a2.5 2.5 0 01-2.5 2.5h-17A2.5 2.5 0 015 22.5V18z" fill="#d97706"/>
                        <path d="M7 17.5c0-4 4-7 9-7s9 3 9 7v3H7v-3z" fill="#fbbf24"/>
                        <path d="M11 12.5l2 3.5M16 11.5l1.5 4M21 12.5l-1.5 3.5" stroke="#92400e" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                    @break
                @case('meat-fish')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M4 16c3.5-5 10-6.5 16-2.5l6.5-4v13l-6.5-4C14 22.5 7.5 21 4 16z" fill="#38bdf8" stroke="#0369a1" stroke-width="1.5" stroke-linejoin="round"/>
                        <circle cx="10.5" cy="15" r="1.4" fill="#0f172a"/>
                        <path d="M15 12.5c1.5 2 1.5 5 0 7" stroke="#e0f2fe" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    @break
                @case('pantry-groceries')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <rect x="8" y="8" width="16" height="19" rx="3.5" fill="#fef3c7" stroke="#b45309" stroke-width="1.6"/>
                        <rect x="10.5" y="5" width="11" height="3.5" rx="1.2" fill="#1f6b3a"/>
                        <rect x="11" y="13.5" width="10" height="7" rx="1.5" fill="#1f6b3a"/>
                        <circle cx="16" cy="17" r="1.8" fill="#fde68a"/>
                    </svg>
                    @break
                @case('drinks')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M9 10h14l-1.5 16a2 2 0 01-2 1.8h-7a2 2 0 01-2-1.8L9 10z" fill="#bbf7d0" stroke="#1f6b3a" stroke-width="1.6"/>
                        <path d="M10.2 15h11.6l-1 10.5a1 1 0 01-1 .9h-7.6a1 1 0 01-1-.9L10.2 15z" fill="#22c55e" opacity="0.75"/>
                        <path d="M16 10l2.5-6h3" stroke="#0f3d21" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @break
                @default
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M5 14l11-9 11 9v12a2 2 0 01-2 2H7a2 2 0 01-2-2V14z" fill="#e8f1eb" stroke="#1f6b3a" stroke-width="1.6" stroke-linejoin="round"/>
                        <rect x="12.5" y="18" width="7" height="10" rx="1" fill="#1f6b3a"/>
                    </svg>
            @endswitch
        </span>

        @if (isset($category->products_count))
            <span class="shrink-0 whitespace-nowrap rounded-full bg-brand-light px-2.5 py-1 text-xs font-semibold tabular-nums text-brand-dark">
                {{ $category->products_count }}
            </span>
        @endif
    </div>

    <div class="mt-4 min-w-0">
        <h3 class="break-words text-sm font-bold leading-snug text-brand-black transition group-hover:text-brand-green sm:text-base">
            {{ __($category->name) }}
        </h3>
        @if ($category->description)
            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-brand-muted">
                {{ $category->description }}
            </p>
        @endif
    </div>
</a>
