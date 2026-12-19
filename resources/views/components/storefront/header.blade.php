@php
    $currentLocale = app()->getLocale();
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
                <span class="text-[11px] font-medium tracking-wide text-brand-secondary">{{ __('All You Need') }}</span>
            </span>
        </a>

        {{-- Desktop navigation links --}}
        <nav aria-label="Primary" class="hidden items-center gap-6 text-sm font-semibold text-brand-black lg:flex">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand-green' : '' }} transition hover:text-brand-green">{{ __('Home') }}</a>
            <a href="{{ route('home') }}#categories" class="transition hover:text-brand-green">{{ __('Categories') }}</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-brand-green' : '' }} transition hover:text-brand-green">{{ __('About') }}</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-brand-green' : '' }} transition hover:text-brand-green">{{ __('Contact') }}</a>
        </nav>

        {{-- Search bar --}}
        <form action="{{ route('home') }}#featured-products" method="GET" role="search" class="order-4 w-full md:order-2 md:max-w-sm md:flex-1 lg:max-w-md">
            <label for="header-search" class="sr-only">{{ __('Search products') }}</label>
            <div class="relative flex items-center">
                <input
                    id="header-search"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ __('Search fresh produce, pantry, drinks...') }}"
                    class="w-full rounded-full border border-gray-300 bg-brand-light py-2.5 pl-4 pr-12 text-sm text-brand-black placeholder-brand-secondary focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                >
                <button
                    type="submit"
                    aria-label="{{ __('Search') }}"
                    class="absolute right-1.5 inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-green text-white transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-1"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </button>
            </div>
        </form>

        {{-- Actions: Language switcher & Mobile menu toggle --}}
        <div class="order-2 flex items-center gap-2 md:order-3">
            <div class="inline-flex items-center rounded-full border border-gray-200 bg-brand-light p-0.5 text-xs font-semibold" role="group" aria-label="Language switcher">
                <a
                    href="{{ route('locale.switch', 'en') }}"
                    class="rounded-full px-2.5 py-1 transition {{ $currentLocale === 'en' ? 'bg-brand-green text-white shadow-sm' : 'text-brand-black hover:text-brand-green' }}"
                >
                    EN
                </a>
                <a
                    href="{{ route('locale.switch', 'am') }}"
                    class="rounded-full px-2.5 py-1 transition {{ $currentLocale === 'am' ? 'bg-brand-green text-white shadow-sm' : 'text-brand-black hover:text-brand-green' }}"
                >
                    አማርኛ
                </a>
            </div>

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
    <div
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-gray-200 bg-white px-4 py-4 lg:hidden"
    >
        <nav aria-label="Mobile" class="flex flex-col space-y-1.5 text-sm font-semibold text-brand-black">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 {{ request()->routeIs('home') ? 'text-brand-green' : '' }} hover:bg-brand-light">{{ __('Home') }}</a>
            <a href="{{ route('home') }}#categories" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 hover:bg-brand-light">{{ __('Categories') }}</a>
            <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 {{ request()->routeIs('about') ? 'text-brand-green' : '' }} hover:bg-brand-light">{{ __('About') }}</a>
            <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2 {{ request()->routeIs('contact') ? 'text-brand-green' : '' }} hover:bg-brand-light">{{ __('Contact') }}</a>
        </nav>
    </div>
</header>
