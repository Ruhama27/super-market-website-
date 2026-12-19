@props(['category', 'delay' => 0])

<a
    href="{{ route('home', ['category' => $category->slug]) }}#featured-products"
    style="--card-delay: {{ (int) $delay }}ms;"
    class="cat-card-reveal group flex min-h-[124px] cursor-pointer flex-col justify-between rounded-2xl border border-brand-border bg-white p-4 shadow-card transition duration-200 hover:-translate-y-1 hover:border-brand-green hover:shadow-card-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2 sm:p-5"
>
    <div class="flex items-start justify-between gap-2">
        <span class="icon-tile-3d flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-brand-green group-hover:text-white">
            @switch($category->slug)
                @case('fruits-vegetables')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5c2.5-3 6-2.5 7 1-3 1.5-5.5 1-7-1zm0 0C9.5 3.5 6 4 5 7.5c3 1.5 5.5 1 7-1zm0 0V21m-5-6a5 5 0 0010 0c0-2.5-2-4.5-5-4.5S7 12.5 7 15z" />
                    </svg>
                    @break
                @case('dairy-eggs')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6l1 4v12a2 2 0 01-2 2H10a2 2 0 01-2-2V7l1-4zm-1 7h8" />
                    </svg>
                    @break
                @case('bakery')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 13a8 8 0 0116 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zm4-3l1.5 2M12 9v3m4-2l-1.5 2" />
                    </svg>
                    @break
                @case('meat-fish')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12c3-4 8-5 13-2l5-3v10l-5-3c-5 3-10 2-13-2zm11-1h.01" />
                    </svg>
                    @break
                @case('pantry-groceries')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10l1 13a1 1 0 01-1 1H7a1 1 0 01-1-1L7 7zm2-3h6v3H9V4z" />
                    </svg>
                    @break
                @case('drinks')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10l-1 12a1 1 0 01-1 1H9a1 1 0 01-1-1L7 8zm5-5v5m-2-5h4" />
                    </svg>
                    @break
                @default
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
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
