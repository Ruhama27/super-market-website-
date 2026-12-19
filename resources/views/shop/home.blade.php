<x-storefront-layout>
    <x-slot:title>Hulu Mart — {{ __('All You Need') }}</x-slot:title>

    {{-- Hero Section --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-16">
            <div class="lg:col-span-6">
                <span class="animate-fade-up inline-flex items-center gap-2 rounded-full bg-brand-light px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-brand-dark">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-brand-green"></span>
                    {{ __('Hulu Mart • Ethiopia') }}
                </span>

                <h1 class="animate-fade-up animate-delay-100 mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-5xl sm:leading-tight">
                    {{ __('Everything You Need,') }} <span class="text-brand-green">{{ __('All in One Place.') }}</span>
                </h1>

                <p class="animate-fade-up animate-delay-200 mt-4 max-w-xl text-base leading-relaxed text-brand-secondary sm:text-lg">
                    {{ __('Discover fresh groceries, everyday essentials, and quality products at great prices. Your everyday shopping, made easier with HULU MART.') }}
                </p>

                <div class="animate-fade-up animate-delay-300 mt-8 flex flex-wrap items-center gap-3">
                    <a
                        href="#featured-products"
                        class="inline-flex items-center justify-center rounded-full bg-brand-green px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-brand-dark hover:shadow-md active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
                    >
                        {{ __('Browse Products') }}
                    </a>
                    <a
                        href="{{ route('about') }}"
                        class="inline-flex items-center justify-center rounded-full border border-gray-300 bg-white px-7 py-3.5 text-sm font-semibold text-brand-black transition duration-200 hover:-translate-y-0.5 hover:border-brand-green hover:text-brand-green active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
                    >
                        {{ __('About Us') }}
                    </a>
                </div>

                <dl class="mt-10 grid grid-cols-3 gap-4 border-t border-gray-100 pt-6">
                    <div>
                        <dt class="text-xs font-medium text-brand-secondary">{{ __('Categories') }}</dt>
                        <dd class="mt-1 text-lg font-extrabold text-brand-black">{{ $categories->count() }} {{ __('Aisles') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-brand-secondary">{{ __('Currency') }}</dt>
                        <dd class="mt-1 text-lg font-extrabold text-brand-black">ETB</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-brand-secondary">{{ __('Quality Products') }}</dt>
                        <dd class="mt-1 text-lg font-extrabold text-brand-black">{{ __('All You Need') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="animate-fade-up animate-delay-200 lg:col-span-6">
                <div class="animate-float-slow relative overflow-hidden rounded-3xl border border-gray-200 bg-brand-light shadow-md transition duration-500 hover:shadow-xl">
                    <img
                        src="{{ asset('images/hero-groceries.jpg') }}"
                        alt="Fresh fruits, vegetables, artisan bread, milk, and roasted coffee beans at Hulu Mart"
                        width="1344"
                        height="756"
                        fetchpriority="high"
                        class="aspect-[16/10] w-full object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section --}}
    <section id="categories" class="reveal mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('Browse Aisles') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Browse by Category') }}
                </h2>
            </div>
            <a href="#featured-products" class="text-sm font-semibold text-brand-green transition hover:text-brand-dark">
                {{ __('View all products') }} &rarr;
            </a>
        </div>

        @if ($categories->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center">
                <p class="text-sm text-brand-secondary">{{ __('No active categories available right now.') }}</p>
            </div>
        @else
            <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Featured Products --}}
    <section id="featured-products" class="reveal border-y border-gray-200 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">
                        {{ $search !== '' ? __('Search Results') : ($activeCategory ? __($activeCategory->name) : __('Handpicked Essentials')) }}
                    </p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                        {{ $search !== '' ? __('Search Results') . ': "' . $search . '"' : ($activeCategory ? __($activeCategory->name) : __('Featured Products')) }}
                    </h2>
                </div>

                @if ($search !== '' || $activeCategory)
                    <a
                        href="{{ route('home') }}#featured-products"
                        class="inline-flex items-center rounded-full border border-gray-300 px-4 py-2 text-xs font-semibold text-brand-black transition hover:border-brand-green hover:text-brand-green"
                    >
                        {{ __('Clear Search') }}
                    </a>
                @endif
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="mt-8 rounded-2xl border border-dashed border-gray-300 bg-brand-light p-10 text-center">
                    <p class="text-base font-semibold text-brand-black">{{ __('No matching products found') }}</p>
                    <p class="mt-1 text-sm text-brand-secondary">{{ __('Try a different keyword or browse our categories above.') }}</p>
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- About HULU MART Section --}}
    <section class="reveal mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-10 lg:grid-cols-12">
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

            <div class="lg:col-span-7">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('About HULU MART') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Everyday Ethiopian Grocery Shopping, Made Simple') }}
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-brand-secondary sm:text-base">
                    {{ __('Hulu Mart is built around a straightforward promise: All You Need in one well-organized supermarket. Browse our catalogue of fresh produce, pantry staples, dairy, bakery, drinks, and household items priced in ETB, then order easily by Telegram or phone.') }}
                </p>

                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl bg-brand-light p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-dark">{{ __('Mission') }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-brand-secondary">
                            {{ __('Make daily grocery shopping convenient, transparent, and accessible for households.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-brand-light p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-dark">{{ __('Vision') }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-brand-secondary">
                            {{ __('A trusted Ethiopian supermarket experience combining fresh goods with simple Telegram and phone ordering.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-brand-light p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-brand-dark">{{ __('Core Values') }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-brand-secondary">
                            {{ __('Quality selection, honest ETB pricing, and respectful customer care.') }}
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <a
                        href="{{ route('about') }}"
                        class="inline-flex items-center rounded-full bg-brand-green px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-dark"
                    >
                        {{ __('Learn More About Us') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Choose HULU MART? --}}
    <section class="reveal border-y border-gray-200 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('The Hulu Mart Standard') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Why Choose HULU MART?') }}
                </h2>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    ['title' => 'Quality Products', 'desc' => 'Carefully selected produce, dairy, bakery, and pantry essentials.'],
                    ['title' => 'Convenient Browsing', 'desc' => 'Organized aisles and fast search to find items in seconds.'],
                    ['title' => 'Competitive Prices', 'desc' => 'Clear pricing in Ethiopian Birr (ETB) across every product.'],
                    ['title' => 'Customer Satisfaction', 'desc' => 'Honest stock availability and attentive service on every Telegram or phone order.'],
                    ['title' => 'Easy Telegram & Phone Ordering', 'desc' => 'Browse the catalogue and order directly by Telegram or phone — no account required.'],
                ] as $index => $benefit)
                    <div class="rounded-2xl border border-gray-200 bg-brand-light p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-green/50 hover:shadow-md">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-green text-xs font-bold text-white">
                            0{{ $index + 1 }}
                        </span>
                        <h3 class="mt-4 text-sm font-bold text-brand-black">{{ __($benefit['title']) }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-brand-secondary">{{ __($benefit['desc']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fresh Arrivals --}}
    @if ($freshArrivals->isNotEmpty())
        <section class="reveal mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('Just Stocked') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                        {{ __('Fresh Arrivals') }}
                    </h2>
                </div>
                <a href="#featured-products" class="text-sm font-semibold text-brand-green transition hover:text-brand-dark">
                    {{ __('View all products') }} &rarr;
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($freshArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Supermarket Gallery --}}
    <section class="reveal border-t border-gray-200 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('Inside Our Aisles') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                        {{ __('Freshness Across Every Shelf') }}
                    </h2>
                </div>
                <a href="#featured-products" class="text-sm font-semibold text-brand-green transition hover:text-brand-dark">
                    {{ __('Browse Products') }} &rarr;
                </a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-brand-light">
                    <img src="{{ asset('images/gallery-produce.jpg') }}" alt="Fresh avocados, tomatoes, red onions, and greens" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-brand-light">
                    <img src="{{ asset('images/gallery-pantry.jpg') }}" alt="Ethiopian coffee beans, grains, spices, and cooking oil" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-brand-light">
                    <img src="{{ asset('images/gallery-bakery-dairy.jpg') }}" alt="Freshly baked bread, milk bottle, and farm eggs" width="1152" height="864" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-brand-light">
                    <img src="{{ asset('images/about-supermarket.jpg') }}" alt="Clean supermarket produce display" width="1200" height="675" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 hover:scale-105">
                </div>
            </div>
        </div>
    </section>

    {{-- Promotional CTA / Order Section --}}
    @php
        $telegramUrl = trim((string) config('hulumart.contact.telegram_url'));
        $primaryPhone = config('hulumart.contact.phones.0');
    @endphp
    <section class="reveal mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-brand-dark px-6 py-10 text-white shadow-sm sm:px-10 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <span class="inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">
                    {{ __('All You Need') }}
                </span>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">
                    {{ __('Ready to Stock Your Kitchen?') }}
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-200">
                    {{ __('Explore our full supermarket catalogue, pick the items you need, and place your order directly by Telegram or phone.') }}
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                @if ($telegramUrl !== '')
                    <a
                        href="{{ $telegramUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex shrink-0 items-center rounded-full bg-white px-6 py-3 text-sm font-bold text-brand-dark transition hover:bg-brand-light"
                    >
                        {{ __('Order on Telegram') }}
                    </a>
                @endif
                @if ($primaryPhone)
                    <a
                        href="tel:{{ preg_replace('/\s+/', '', $primaryPhone) }}"
                        class="inline-flex shrink-0 items-center rounded-full border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10"
                    >
                        {{ __('Call to order') }}
                    </a>
                @endif
                <a
                    href="#featured-products"
                    class="inline-flex shrink-0 items-center rounded-full border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10"
                >
                    {{ __('Browse All Products') }}
                </a>
            </div>
        </div>
    </section>
</x-storefront-layout>
