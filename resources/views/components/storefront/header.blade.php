@php
    $basketCount = app(\App\Services\BasketService::class)->count();
@endphp

<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Wordmark with leaf-cart inspired icon --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green text-white shadow-sm">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-7H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12.5 5.5c1.5-2 4-2 5 0-1 2-3.5 2-5 0z" />
                </svg>
            </span>
            <span class="flex flex-col leading-none">
                <span class="text-lg font-extrabold tracking-tight text-brand-black">HULU <span class="text-brand-green">MART</span></span>
                <span class="text-[11px] font-medium tracking-wide text-brand-secondary">All You Need</span>
            </span>
        </a>

        {{-- Desktop navigation links --}}
        <nav aria-label="Primary" class="hidden items-center gap-6 text-sm font-semibold text-brand-black lg:flex">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand-green' : '' }} transition hover:text-brand-green">Home</a>
            <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*', 'products.*') ? 'text-brand-green' : '' }} transition hover:text-brand-green">Shop</a>
            <a href="{{ route('home') }}#categories" class="transition hover:text-brand-green">Categories</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-brand-green' : '' }} transition hover:text-brand-green">About</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-brand-green' : '' }} transition hover:text-brand-green">Contact</a>
        </nav>

        {{-- Search bar --}}
        <form action="{{ route('shop.index') }}" method="GET" role="search" class="order-4 w-full md:order-2 md:max-w-sm md:flex-1 lg:max-w-md">
            <label for="header-search" class="sr-only">Search products</label>
            <div class="relative flex items-center">
                <input
                    id="header-search"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search fresh produce, pantry, drinks..."
                    class="w-full rounded-full border border-gray-300 bg-brand-light py-2.5 pl-4 pr-12 text-sm text-brand-black placeholder-brand-secondary focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                >
                <button
                    type="submit"
                    aria-label="Search"
                    class="absolute right-1.5 inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-green text-white transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-1"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </button>
            </div>
        </form>

        {{-- Actions: Basket & Mobile menu toggle --}}
        <div class="order-2 flex items-center gap-2.5 md:order-3">
            <a
                href="{{ route('basket.index') }}"
                aria-label="Shopping basket ({{ $basketCount }} items)"
                class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3.5 py-2 text-sm font-semibold text-brand-black transition hover:border-brand-green hover:text-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
            >
                <svg class="h-5 w-5 text-brand-green" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                <span class="hidden sm:inline">Basket</span>
                <span class="rounded-full bg-brand-light px-2 py-0.5 text-xs font-bold text-brand-dark">{{ $basketCount }}</span>
            </a>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-label="Toggle navigation menu"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 text-brand-black transition hover:border-brand-green hover:text-brand-green lg:hidden"
            >
                <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile navigation drawer --}}
    <div x-show="mobileMenuOpen" x-cloak class="border-t border-gray-200 bg-white px-4 py-4 lg:hidden">
        <nav aria-label="Mobile" class="flex flex-col space-y-1.5 text-sm font-semibold text-brand-black">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 {{ request()->routeIs('home') ? 'text-brand-green' : '' }} hover:bg-brand-light">Home</a>
            <a href="{{ route('shop.index') }}" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 {{ request()->routeIs('shop.*', 'products.*') ? 'text-brand-green' : '' }} hover:bg-brand-light">Shop</a>
            <a href="{{ route('home') }}#categories" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 hover:bg-brand-light">Categories</a>
            <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 {{ request()->routeIs('about') ? 'text-brand-green' : '' }} hover:bg-brand-light">About</a>
            <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 {{ request()->routeIs('contact') ? 'text-brand-green' : '' }} hover:bg-brand-light">Contact</a>
        </nav>
    </div>
</header>
