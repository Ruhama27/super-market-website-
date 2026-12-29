<x-storefront-layout>
    <x-slot:title>Hulu Mart — {{ __('All You Need') }}</x-slot:title>

    @php
        $telegramUrl = trim((string) config('hulumart.contact.telegram_url'));
        $phones = config('hulumart.contact.phones', []);
        $primaryPhone = $phones[0] ?? null;
        $address = trim((string) config('hulumart.contact.address'));
        $hours = trim((string) config('hulumart.contact.hours'));
        $mapUrl = trim((string) config('hulumart.contact.map_url'));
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
                <h1 class="animate-fade-up animate-delay-100 break-words text-3xl font-extrabold leading-tight tracking-tight text-brand-black sm:text-4xl lg:text-5xl">
                    {{ __('The Best and the Only') }}
                    <span class="block text-brand-green">{{ __('Supermarket in Debre Birhan.') }}</span>
                </h1>

                <p class="animate-fade-up animate-delay-200 mt-4 max-w-xl text-sm leading-relaxed text-brand-muted sm:text-base lg:text-lg">
                    {{ __('Discover fresh groceries, everyday essentials, and quality products at great prices. Your everyday shopping, made easier with HULU MART.') }}
                </p>

                <div class="animate-fade-up animate-delay-300 mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <span data-magnetic="7" class="magnetic-wrap w-full sm:w-auto">
                        <a
                            href="#categories"
                            class="btn-primary magnetic-btn w-full px-8 py-3.5 text-base sm:w-auto"
                        >
                            <span>{{ __('Browse Products') }}</span>
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </span>
                </div>

                @if ($address !== '' || $hours !== '' || $mapUrl !== '')
                    <div class="animate-fade-up animate-delay-300 mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-brand-border pt-5 text-xs font-medium text-brand-muted sm:text-sm">
                        @if ($address !== '')
                            <span class="inline-flex items-center gap-1.5 text-brand-black">
                                <svg class="h-4 w-4 shrink-0 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                                <span>{{ __($address) }}</span>
                            </span>
                        @endif

                        @if ($hours !== '')
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 shrink-0 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ $hours }}</span>
                            </span>
                        @endif

                        @if ($mapUrl !== '')
                            <a
                                href="{{ $mapUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 font-semibold text-brand-green underline-offset-4 transition hover:text-brand-dark hover:underline"
                            >
                                <span>{{ __('View on Google Maps') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                @endif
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
                            src="{{ asset('images/hero-storefront.jpg') }}"
                            alt="Hulu Mart storefront — All You Need, Debre Birhan"
                            width="1280"
                            height="960"
                            fetchpriority="high"
                            class="aspect-[4/3] w-full object-cover object-top"
                        >
                    </div>

                    {{-- Floating 3D Grocery Basket Badge: Top-Right (Desktop) --}}
                    <div class="layer-z-lg animate-float-alt glass-green-pill absolute -right-3 top-6 hidden items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-bold lg:flex">
                        <svg class="h-4 w-4 shrink-0 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                        </svg>
                        <span>{{ __('All You Need') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section: Clean Database-Driven Category Cards --}}
    <section id="categories" class="reveal mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <div id="category-grid">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Browse Aisles') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                        {{ __('Browse by Category') }}
                    </h2>
                </div>
            </div>

            @if ($categories->isEmpty())
                <div class="mt-6 rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center">
                    <p class="text-sm text-brand-muted">{{ __('No active categories available right now.') }}</p>
                </div>
            @else
                <div class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-3">
                    @foreach ($categories as $category)
                        <x-category-card :category="$category" :delay="$loop->index * 60" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Featured Products / Search Results --}}
    @if ($featuredProducts->isNotEmpty() || $search !== '' || $activeCategory)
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
    @endif

    {{-- Fresh Arrivals removed: products are displayed only when a category or search is selected --}}

    {{-- Trust Points: Why Choose HULU MART? --}}
    <section class="reveal border-y border-brand-border bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('The Hulu Mart Standard') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Why Choose HULU MART?') }}
                </h2>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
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
                        src="{{ asset('images/about-shelves.jpg') }}"
                        alt="Well-stocked Hulu Mart shelves with pantry staples, grains, pasta, and baby care"
                        width="1152"
                        height="864"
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
                <figure class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/gallery-store-home.jpg') }}" alt="Hulu Mart pillows, bedding, and home goods display" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                    <figcaption class="px-3.5 py-2.5 text-xs font-semibold text-brand-black sm:text-sm">{{ __('Home Goods & Bedding') }}</figcaption>
                </figure>
                <figure class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/gallery-store-pantry.jpg') }}" alt="Hulu Mart pantry shelves with dairy powder, oats, sauces, and cooking oils" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                    <figcaption class="px-3.5 py-2.5 text-xs font-semibold text-brand-black sm:text-sm">{{ __('Pantry & Baby Care') }}</figcaption>
                </figure>
                <figure class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/gallery-store-beverages.jpg') }}" alt="Hulu Mart beverages, wine, and spirits shelf" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                    <figcaption class="px-3.5 py-2.5 text-xs font-semibold text-brand-black sm:text-sm">{{ __('Beverages & Drinks') }}</figcaption>
                </figure>
                <figure class="overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    <img src="{{ asset('images/gallery-store-personal-care.jpg') }}" alt="Hulu Mart personal care, lotions, shampoos, and skincare shelves" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                    <figcaption class="px-3.5 py-2.5 text-xs font-semibold text-brand-black sm:text-sm">{{ __('Personal Care & Skincare') }}</figcaption>
                </figure>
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
