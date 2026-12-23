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
                @case('beverages')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M9 10h14l-1.5 16a2 2 0 01-2 1.8h-7a2 2 0 01-2-1.8L9 10z" fill="#bbf7d0" stroke="#1f6b3a" stroke-width="1.6"/>
                        <path d="M10.2 15h11.6l-1 10.5a1 1 0 01-1 .9h-7.6a1 1 0 01-1-.9L10.2 15z" fill="#22c55e" opacity="0.75"/>
                        <path d="M16 10l2.5-6h3" stroke="#0f3d21" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @break
                @case('cleaning')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M12 10h8l1.5 4.5V26a2 2 0 01-2 2h-7a2 2 0 01-2-2V14.5L12 10z" fill="#e0f2fe" stroke="#0284c7" stroke-width="1.6"/>
                        <path d="M13 6h6v4h-6V6z" fill="#1f6b3a"/>
                        <path d="M19 7.5h4.5M10.5 17.5h11" stroke="#0284c7" stroke-width="1.6" stroke-linecap="round"/>
                        <circle cx="24.5" cy="11.5" r="1.4" fill="#22c55e"/>
                    </svg>
                    @break
                @case('dairy')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M11 6h6l1.5 4.5V25a2 2 0 01-2 2h-5a2 2 0 01-2-2V10.5L11 6z" fill="#f8fafc" stroke="#1f6b3a" stroke-width="1.6"/>
                        <rect x="10" y="4.5" width="8" height="2.5" rx="1" fill="#1f6b3a"/>
                        <path d="M9.5 15.5h9v6.5h-9v-6.5z" fill="#bae6fd"/>
                        <ellipse cx="22.5" cy="22" rx="4" ry="5" fill="#fde68a" stroke="#d97706" stroke-width="1.4"/>
                    </svg>
                    @break
                @case('pastina')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M6 16h20a10 10 0 01-20 0z" fill="#fef3c7" stroke="#d97706" stroke-width="1.6" stroke-linejoin="round"/>
                        <path d="M9 15.5c1.5-4 4-6 7-6s5.5 2 7 6" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
                        <path d="M11.5 15.5c1-2.5 2.8-3.8 4.5-3.8s3.5 1.3 4.5 3.8" stroke="#b45309" stroke-width="1.6" stroke-linecap="round"/>
                        <rect x="11" y="25" width="10" height="2.2" rx="1.1" fill="#d97706"/>
                    </svg>
                    @break
                @case('pantry-grains')
                    <svg class="h-7 w-7 transition duration-300 group-hover:scale-110 group-hover:-rotate-3" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <rect x="8" y="8" width="16" height="19" rx="3.5" fill="#fef3c7" stroke="#b45309" stroke-width="1.6"/>
                        <rect x="10.5" y="5" width="11" height="3.5" rx="1.2" fill="#1f6b3a"/>
                        <rect x="11" y="13.5" width="10" height="7" rx="1.5" fill="#1f6b3a"/>
                        <circle cx="16" cy="17" r="1.8" fill="#fde68a"/>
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
