<x-storefront-layout>
    <x-slot:title>Hulu Mart — {{ __('All You Need') }}</x-slot:title>

    @php
        $telegramUrl = trim((string) config('hulumart.contact.telegram_url'));
        $phones = config('hulumart.contact.phones', []);
        $primaryPhone = $phones[0] ?? null;
    @endphp

    {{-- Hero Section: Single Clear Primary CTA + Interactive 3D Stage + Subtle Floating Leaves --}}
    <section class="relative overflow-hidden border-b border-brand-border bg-white">
        {{-- Subtle Floating Nature Leaves (decorative, non-blocking, hidden on small mobile) --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 hidden md:block">
            <svg class="animate-leaf-drift absolute left-[4%] top-12 h-6 w-6 text-brand-green/25" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
            </svg>
            <svg class="animate-leaf-drift absolute right-[5%] top-10 h-7 w-7 text-brand-green/20" style="animation-delay: 1.4s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
            </svg>
            <svg class="animate-leaf-drift absolute bottom-10 left-[46%] h-5 w-5 text-brand-green/20" style="animation-delay: 2.6s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
            </svg>
        </div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-4 py-10 sm:px-6 sm:py-14 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-16">
            <div class="min-w-0 lg:col-span-6">
                <span class="animate-fade-up glass-green-pill inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold">
                    <span class="h-2 w-2 shrink-0 animate-pulse rounded-full bg-brand-green" aria-hidden="true"></span>
                    <span>{{ __('Hulu Mart • Ethiopia') }} &bull; {{ __('Fresh Today') }}</span>
                </span>

                <h1 class="animate-fade-up animate-delay-100 mt-4 break-words text-3xl font-extrabold leading-tight tracking-tight text-brand-black sm:text-4xl lg:text-5xl">
                    {{ __('Everything You Need,') }}
                    <span class="block text-brand-green">{{ __('All in One Place.') }}</span>
                </h1>

                <p class="animate-fade-up animate-delay-200 mt-4 max-w-xl text-sm leading-relaxed text-brand-muted sm:text-base lg:text-lg">
                    {{ __('Discover fresh groceries, everyday essentials, and quality products at great prices. Your everyday shopping, made easier with HULU MART.') }}
                </p>

                <div class="animate-fade-up animate-delay-300 mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <span data-magnetic="7" class="magnetic-wrap w-full sm:w-auto">
                        <a
                            href="#featured-products"
                            class="btn-primary magnetic-btn w-full px-8 py-3.5 text-base sm:w-auto"
                        >
                            <span>{{ __('Browse Products') }}</span>
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </span>
                    <span data-magnetic="6" class="magnetic-wrap w-full sm:w-auto">
                        <a
                            href="#categories"
                            class="btn-secondary magnetic-btn w-full px-7 py-3.5 text-base sm:w-auto"
                        >
                            {{ __('Explore Categories') }}
                        </a>
                    </span>
                </div>

                <dl class="mt-9 grid grid-cols-3 gap-4 border-t border-brand-border pt-6">
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-brand-muted">{{ __('Categories') }}</dt>
                        <dd class="mt-1 text-base font-extrabold tabular-nums text-brand-black sm:text-lg">
                            {{ $categories->count() }} {{ __('Aisles') }}
                        </dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-brand-muted">{{ __('Currency') }}</dt>
                        <dd class="mt-1 text-base font-extrabold text-brand-black sm:text-lg">ETB</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-brand-muted">{{ __('Quality Products') }}</dt>
                        <dd class="mt-1 text-base font-extrabold text-brand-black sm:text-lg">{{ __('All You Need') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Interactive 3D Hero Stage (degrades gracefully to static image on touch/mobile) --}}
            <div class="animate-fade-up animate-delay-200 stage-3d relative lg:col-span-6" data-tilt="4">
                {{-- Subtle ambient backdrop glow with gentle scroll parallax --}}
                <div
                    aria-hidden="true"
                    data-parallax="0.06"
                    class="pointer-events-none absolute -inset-3 rounded-[2rem] bg-brand-soft/80 blur-2xl"
                ></div>

                <div class="stage-3d-inner relative">
                    {{-- Main 3D Showcase Image --}}
                    <div class="relative overflow-hidden rounded-3xl border border-white bg-brand-light shadow-card-hover ring-1 ring-brand-border">
                        <img
                            src="{{ asset('images/hero-groceries.jpg') }}"
                            alt="Fresh fruits, vegetables, artisan bread, milk, and roasted coffee beans at Hulu Mart"
                            width="1344"
                            height="756"
                            fetchpriority="high"
                            class="aspect-[16/10] w-full object-cover"
                        >
                    </div>

                    {{-- Floating 3D Depth Badge: Top-Left (Desktop/Tablet) --}}
                    <div class="layer-z-md animate-float-slow glass-panel absolute -left-4 -top-4 hidden items-center gap-2.5 rounded-2xl px-3.5 py-2.5 sm:flex">
                        <span class="icon-tile-3d flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-brand-green">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5c2.5-3 6-2.5 7 1-3 1.5-5.5 1-7-1zm0 0C9.5 3.5 6 4 5 7.5c3 1.5 5.5 1 7-1zm0 0V21" />
                            </svg>
                        </span>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-brand-black">{{ __('Fresh Today') }}</p>
                            <p class="text-xs font-medium text-brand-muted">{{ __('Quality Products') }}</p>
                        </div>
                    </div>

                    {{-- Floating 3D Grocery Basket Badge: Top-Right (Desktop) --}}
                    <div class="layer-z-lg animate-float-alt glass-green-pill absolute -right-3 top-6 hidden items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-bold lg:flex">
                        <svg class="h-4 w-4 shrink-0 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                        </svg>
                        <span>{{ __('All You Need') }}</span>
                    </div>

                    {{-- Floating 3D Depth Badge: Bottom-Right (Desktop/Tablet) --}}
                    <div class="layer-z-lg animate-float-alt glass-panel absolute -bottom-4 -right-4 hidden items-center gap-2.5 rounded-2xl px-3.5 py-2.5 sm:flex">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-green text-white shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                            </svg>
                        </span>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold tabular-nums text-brand-black">{{ $categories->count() }} {{ __('Aisles') }} &bull; ETB</p>
                            <p class="text-xs font-medium text-brand-muted">{{ __('Debre Birhan Branch') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section: 2-Column 3D Image Stack Intro + Scroll-Driven Category Cards --}}
    <section id="categories" class="reveal mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        {{-- 1. Category Introduction (Text Left, 5-Layer 3D Image Stack Right) --}}
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Staggered Text Content in Subtle Glass Panel --}}
            <div class="glass-panel min-w-0 rounded-3xl p-6 sm:p-8 lg:col-span-5">
                <p
                    style="--stagger-delay: 0ms;"
                    class="stagger-item glass-green-pill inline-flex items-center gap-2 rounded-full px-3.5 py-1 text-xs font-bold uppercase tracking-wider"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-green" aria-hidden="true"></span>
                    <span>{{ __('DISCOVER HULU MART') }}</span>
                </p>

                <h2
                    style="--stagger-delay: 90ms;"
                    class="stagger-item mt-4 break-words text-3xl font-extrabold leading-tight tracking-tight text-brand-black sm:text-4xl"
                >
                    {{ __('Explore Our Categories') }}
                </h2>

                <p
                    style="--stagger-delay: 180ms;"
                    class="stagger-item mt-3 max-w-lg text-sm leading-relaxed text-brand-muted sm:text-base"
                >
                    {{ __('From fresh farm produce to everyday essentials, discover everything you need in one place.') }}
                </p>

                <div style="--stagger-delay: 260ms;" class="stagger-item mt-6">
                    <span data-magnetic="7" class="magnetic-wrap w-full sm:w-auto">
                        <a
                            href="#category-grid"
                            class="btn-primary magnetic-btn w-full px-7 py-3.5 sm:w-auto"
                        >
                            <span>{{ __('Explore All Categories') }}</span>
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" />
                            </svg>
                        </a>
                    </span>
                </div>
            </div>

            {{-- Right Column: Overlapping 3D Grocery Image Stack (5 layers) --}}
            <div class="lg:col-span-7">
                <div
                    data-cat-stack
                    class="cat-stack-stage relative mx-auto h-[290px] w-full max-w-xl sm:h-[360px] lg:h-[420px]"
                >
                    {{-- Ambient soft green backdrop --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute inset-4 rounded-[2rem] bg-brand-soft/75 blur-2xl"
                    ></div>

                    {{-- Layer 1 (Back Left): Supermarket Produce Aisle --}}
                    <div
                        style="--stack-rot: -6deg; --stack-delay: 80ms;"
                        class="cat-stack-entrance absolute left-0 top-6 z-10 w-[52%] sm:top-8 sm:w-[48%]"
                    >
                        <div
                            data-stack-layer
                            data-depth-y="-12"
                            data-depth-x="-10"
                            data-rot="-6"
                            data-rot-shift="-1.5"
                            data-scale-shift="0.02"
                            class="cat-stack-layer overflow-hidden rounded-2xl border-2 border-white bg-white shadow-card"
                        >
                            <img
                                src="{{ asset('images/about-supermarket.jpg') }}"
                                alt="Fresh supermarket fruits and vegetables aisle"
                                width="1200"
                                height="675"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            >
                        </div>
                    </div>

                    {{-- Layer 2 (Back Right): Pantry & Coffee Essentials --}}
                    <div
                        style="--stack-rot: 5deg; --stack-delay: 160ms;"
                        class="cat-stack-entrance absolute right-0 top-0 z-20 w-[50%] sm:w-[46%]"
                    >
                        <div
                            data-stack-layer
                            data-depth-y="-18"
                            data-depth-x="12"
                            data-rot="5"
                            data-rot-shift="2"
                            data-scale-shift="0.025"
                            class="cat-stack-layer overflow-hidden rounded-2xl border-2 border-white bg-white shadow-card"
                        >
                            <img
                                src="{{ asset('images/gallery-pantry.jpg') }}"
                                alt="Ethiopian coffee beans, grains, spices, and pantry essentials"
                                width="1152"
                                height="864"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            >
                        </div>
                    </div>

                    {{-- Layer 3 (Center Hero Layer): Fresh Fruits & Vegetables --}}
                    <div
                        style="--stack-rot: -2deg; --stack-delay: 240ms;"
                        class="cat-stack-entrance absolute left-[20%] top-[18%] z-30 w-[60%] sm:left-[22%] sm:top-[16%] sm:w-[56%]"
                    >
                        <div
                            data-stack-layer
                            data-depth-y="14"
                            data-depth-x="0"
                            data-rot="-2"
                            data-rot-shift="1.2"
                            data-scale-shift="0.03"
                            class="cat-stack-layer animate-float-slow overflow-hidden rounded-3xl border-4 border-white bg-white shadow-card-hover ring-1 ring-brand-border"
                        >
                            <img
                                src="{{ asset('images/gallery-produce.jpg') }}"
                                alt="Fresh avocados, tomatoes, red onions, and leafy greens"
                                width="1152"
                                height="864"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            >
                        </div>
                    </div>

                    {{-- Layer 4 (Front Left): Bakery & Dairy --}}
                    <div
                        style="--stack-rot: 4deg; --stack-delay: 320ms;"
                        class="cat-stack-entrance absolute bottom-2 left-[4%] z-40 w-[46%] sm:bottom-3 sm:left-[6%] sm:w-[44%]"
                    >
                        <div
                            data-stack-layer
                            data-depth-y="22"
                            data-depth-x="-14"
                            data-rot="4"
                            data-rot-shift="-2"
                            data-scale-shift="0.025"
                            class="cat-stack-layer animate-float-alt overflow-hidden rounded-2xl border-2 border-white bg-white shadow-card-hover"
                        >
                            <img
                                src="{{ asset('images/gallery-bakery-dairy.jpg') }}"
                                alt="Freshly baked bread loaves, milk bottle, and farm eggs"
                                width="1152"
                                height="864"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            >
                        </div>
                    </div>

                    {{-- Layer 5 (Front Right): Fresh Groceries Composition --}}
                    <div
                        style="--stack-rot: -4deg; --stack-delay: 400ms;"
                        class="cat-stack-entrance absolute bottom-0 right-[2%] z-50 w-[44%] sm:bottom-2 sm:right-[4%] sm:w-[42%]"
                    >
                        <div
                            data-stack-layer
                            data-depth-y="28"
                            data-depth-x="14"
                            data-rot="-4"
                            data-rot-shift="2.4"
                            data-scale-shift="0.03"
                            class="cat-stack-layer overflow-hidden rounded-2xl border-2 border-white bg-white shadow-card-hover ring-1 ring-brand-green/20"
                        >
                            <img
                                src="{{ asset('images/hero-groceries.jpg') }}"
                                alt="Assorted fresh fruits, vegetables, bread, milk, and coffee"
                                width="1344"
                                height="756"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            >
                        </div>
                    </div>

                    {{-- Floating Glass Label: Top-Left (non-obscuring) --}}
                    <div class="glass-green-pill animate-float-slow pointer-events-none absolute -top-2 left-2 z-50 hidden items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold sm:inline-flex">
                        <span class="h-2 w-2 rounded-full bg-brand-green" aria-hidden="true"></span>
                        <span>{{ __('Fresh Produce') }}</span>
                    </div>

                    {{-- Floating Glass Label: Bottom-Center (non-obscuring) --}}
                    <div class="glass-panel animate-float-alt pointer-events-none absolute -bottom-3 left-1/2 z-50 hidden -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-bold text-brand-dark sm:inline-flex">
                        <span>{{ __('Pantry & Bakery') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Seamless Transition into Database-Driven Category Grid --}}
        <div id="category-grid" class="mt-12 border-t border-brand-border pt-10 sm:mt-16 sm:pt-12">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Browse Aisles') }}</p>
                    <h3 class="mt-1 text-xl font-extrabold tracking-tight text-brand-black sm:text-2xl">
                        {{ __('Browse by Category') }}
                    </h3>
                </div>
                <a href="#featured-products" class="inline-flex min-h-[36px] cursor-pointer items-center gap-1 text-sm font-semibold text-brand-green transition hover:text-brand-dark">
                    <span>{{ __('View all products') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @if ($categories->isEmpty())
                <div class="mt-6 rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center">
                    <p class="text-sm text-brand-muted">{{ __('No active categories available right now.') }}</p>
                </div>
            @else
                <div class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4">
                    @foreach ($categories as $category)
                        <x-category-card :category="$category" :delay="$loop->index * 60" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Featured Products / Search Results --}}
    <section id="featured-products" class="reveal border-y border-brand-border bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">
                        {{ $search !== '' ? __('Search Results') : ($activeCategory ? __($activeCategory->name) : __('Handpicked Essentials')) }}
                    </p>
                    <h2 class="mt-1 break-words text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                        {{ $search !== '' ? __('Search Results') . ': "' . $search . '"' : ($activeCategory ? __($activeCategory->name) : __('Featured Products')) }}
                    </h2>
                </div>

                @if ($search !== '' || $activeCategory)
                    <a
                        href="{{ route('home') }}#featured-products"
                        class="btn-secondary shrink-0 px-5 py-2 text-xs"
                    >
                        {{ __('Clear Search') }}
                    </a>
                @endif
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="mt-8 flex flex-col items-center justify-center rounded-2xl border border-dashed border-gray-300 bg-brand-light px-6 py-12 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-brand-green shadow-card">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                        </svg>
                    </span>
                    <p class="mt-4 text-base font-bold text-brand-black">{{ __('No matching products found') }}</p>
                    <p class="mt-1 max-w-md text-sm text-brand-muted">{{ __('Try a different keyword or browse our categories above.') }}</p>
                    @if ($search !== '' || $activeCategory)
                        <a href="{{ route('home') }}#featured-products" class="btn-primary mt-5">
                            {{ __('Clear Search') }}
                        </a>
                    @endif
                </div>
            @else
                <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Fresh Arrivals --}}
    @if ($freshArrivals->isNotEmpty())
        <section class="reveal mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Just Stocked') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                        {{ __('Fresh Arrivals') }}
                    </h2>
                </div>
                <a href="#featured-products" class="inline-flex min-h-[36px] cursor-pointer items-center gap-1 text-sm font-semibold text-brand-green transition hover:text-brand-dark">
                    <span>{{ __('View all products') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($freshArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Trust Points: Why Choose HULU MART? --}}
    <section class="reveal border-y border-brand-border bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('The Hulu Mart Standard') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Why Choose HULU MART?') }}
                </h2>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="rounded-2xl border border-brand-border bg-brand-light p-5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-green/50 hover:shadow-card">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-brand-black">{{ __('Quality Products') }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-brand-muted">{{ __('Carefully selected produce, dairy, bakery, and pantry essentials.') }}</p>
                </div>

                <div class="rounded-2xl border border-brand-border bg-brand-light p-5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-green/50 hover:shadow-card">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-brand-black">{{ __('Convenient Browsing') }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-brand-muted">{{ __('Organized aisles and fast search to find items in seconds.') }}</p>
                </div>

                <div class="rounded-2xl border border-brand-border bg-brand-light p-5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-green/50 hover:shadow-card">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-brand-black">{{ __('Competitive Prices') }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-brand-muted">{{ __('Clear pricing in Ethiopian Birr (ETB) across every product.') }}</p>
                </div>

                <div class="rounded-2xl border border-brand-border bg-brand-light p-5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-green/50 hover:shadow-card">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-brand-black">{{ __('Customer Satisfaction') }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-brand-muted">{{ __('Honest stock availability and attentive service on every Telegram or phone order.') }}</p>
                </div>

                <div class="rounded-2xl border border-brand-border bg-brand-light p-5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-green/50 hover:shadow-card sm:col-span-2 lg:col-span-1">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-brand-black">{{ __('Easy Telegram & Phone Ordering') }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-brand-muted">{{ __('Browse the catalogue and order directly by Telegram or phone — no account required.') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- About HULU MART Summary --}}
    <section class="reveal mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <div class="grid items-center gap-8 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl bg-brand-light">
                    <img
                        src="{{ asset('images/about-supermarket.jpg') }}"
                        alt="Clean and organized fresh produce aisle at Hulu Mart"
                        width="1200"
                        height="675"
                        loading="lazy"
                        class="aspect-[4/3] w-full object-cover"
                    >
                </div>
            </div>

            <div class="min-w-0 lg:col-span-7">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('About HULU MART') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Everyday Ethiopian Grocery Shopping, Made Simple') }}
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-brand-muted sm:text-base">
                    {{ __('Hulu Mart is built around a straightforward promise: All You Need in one well-organized supermarket. Browse our catalogue of fresh produce, pantry staples, dairy, bakery, drinks, and household items priced in ETB, then order easily by Telegram or phone.') }}
                </p>

                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl bg-brand-light p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-dark">{{ __('Mission') }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-brand-muted">
                            {{ __('Make daily grocery shopping convenient, transparent, and accessible for households.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-brand-light p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-dark">{{ __('Vision') }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-brand-muted">
                            {{ __('A trusted Ethiopian supermarket experience combining fresh goods with simple Telegram and phone ordering.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-brand-light p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-dark">{{ __('Core Values') }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-brand-muted">
                            {{ __('Quality selection, honest ETB pricing, and respectful customer care.') }}
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('about') }}" class="btn-secondary">
                        {{ __('Learn More About Us') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Supermarket Gallery --}}
    <section class="reveal border-t border-brand-border bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Inside Our Aisles') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                        {{ __('Freshness Across Every Shelf') }}
                    </h2>
                </div>
                <a href="#featured-products" class="inline-flex min-h-[36px] cursor-pointer items-center gap-1 text-sm font-semibold text-brand-green transition hover:text-brand-dark">
                    <span>{{ __('Browse Products') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="mt-7 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <div class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/gallery-produce.jpg') }}" alt="Fresh avocados, tomatoes, red onions, and greens" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
                <div class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/gallery-pantry.jpg') }}" alt="Ethiopian coffee beans, grains, spices, and cooking oil" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
                <div class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/gallery-bakery-dairy.jpg') }}" alt="Freshly baked bread, milk bottle, and farm eggs" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
                <div class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/about-supermarket.jpg') }}" alt="Clean supermarket produce display" width="1200" height="675" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
            </div>
        </div>
    </section>

    {{-- Clean Order by Phone / Telegram Section --}}
    <section class="reveal mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-brand-dark px-6 py-10 text-white shadow-card-hover sm:px-10 sm:py-12 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <span class="glass-dark-badge inline-flex rounded-full px-3.5 py-1 text-xs font-semibold text-white">
                    {{ __('All You Need') }}
                </span>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">
                    {{ __('Ready to Stock Your Kitchen?') }}
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-100 sm:text-base">
                    {{ __('Explore our full supermarket catalogue, pick the items you need, and place your order directly by Telegram or phone.') }}
                </p>
            </div>

            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap">
                @if ($telegramUrl !== '')
                    <span data-magnetic="7" class="magnetic-wrap w-full sm:w-auto">
                        <a
                            href="{{ $telegramUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="magnetic-btn inline-flex min-h-tap w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-brand-dark shadow-sm transition hover:bg-brand-soft active:scale-[0.98] focus-visible:outline-white sm:w-auto"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                            </svg>
                            <span>{{ __('Order on Telegram') }}</span>
                        </a>
                    </span>
                @endif

                @if ($primaryPhone)
                    <span data-magnetic="7" class="magnetic-wrap w-full sm:w-auto">
                        <a
                            href="tel:{{ preg_replace('/\s+/', '', $primaryPhone) }}"
                            class="magnetic-btn inline-flex min-h-tap w-full cursor-pointer items-center justify-center gap-2 rounded-full {{ $telegramUrl !== '' ? 'border border-white/50 text-white hover:bg-white/10' : 'bg-white text-brand-dark hover:bg-brand-soft' }} px-6 py-3 text-sm font-bold transition active:scale-[0.98] focus-visible:outline-white sm:w-auto"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                            <span>{{ __('Call to order') }}</span>
                        </a>
                    </span>
                @endif
            </div>
        </div>
    </section>
</x-storefront-layout>
