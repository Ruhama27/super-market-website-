@php
    $currentLocale = app()->getLocale();
    $primaryPhone = config('hulumart.contact.phones.0');
    $telegramUrl = trim((string) config('hulumart.contact.telegram_url'));
@endphp

<header x-data="{ mobileMenuOpen: false }" class="glass-nav sticky top-0 z-40">
    {{-- Compact Top Utility Bar (Desktop & Tablet) --}}
    @if ($primaryPhone || $telegramUrl !== '')
        <div class="hidden border-b border-white/10 bg-brand-dark text-white sm:block">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-1.5 text-xs sm:px-6 lg:px-8">
                <p class="font-medium text-gray-100">
                    {{ __('Hulu Mart • Ethiopia') }} &mdash; {{ __('All You Need') }}
                </p>
                <div class="flex items-center gap-4">
                    @if ($primaryPhone)
                        <a
                            href="tel:{{ preg_replace('/\s+/', '', $primaryPhone) }}"
                            class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-white transition hover:text-brand-soft focus-visible:outline-white"
                        >
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                            <span>{{ $primaryPhone }}</span>
                        </a>
                    @endif
                    @if ($telegramUrl !== '')
                        <a
                            href="{{ $telegramUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-white transition hover:text-brand-soft focus-visible:outline-white"
                        >
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                            </svg>
                            <span>{{ __('Telegram') }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Main Header Row --}}
    <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            {{-- Wordmark with leaf-cart logo --}}
            <a
                href="{{ route('home') }}"
                class="flex min-h-tap shrink-0 cursor-pointer items-center gap-2.5 rounded-xl pr-2 transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2"
            >
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-green text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-7H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12.5 5.5c1.5-2 4-2 5 0-1 2-3.5 2-5 0z" />
                    </svg>
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="whitespace-nowrap text-base font-extrabold tracking-tight text-brand-black sm:text-lg">
                        HULU <span class="text-brand-green">MART</span>
                    </span>
                    <span class="whitespace-nowrap text-xs font-medium text-brand-muted">{{ __('All You Need') }}</span>
                </span>
            </a>

            {{-- Desktop Navigation Links --}}
            <nav aria-label="{{ __('Navigation') }}" class="hidden items-center gap-1 text-sm font-semibold text-brand-black lg:flex">
                <a
                    href="{{ route('home') }}"
                    class="min-h-tap inline-flex cursor-pointer items-center rounded-full px-3.5 py-2 transition {{ request()->routeIs('home') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light hover:text-brand-green' }}"
                >
                    {{ __('Home') }}
                </a>
                <a
                    href="{{ route('categories.index') }}"
                    class="min-h-tap inline-flex cursor-pointer items-center rounded-full px-3.5 py-2 transition {{ request()->routeIs('categories.index') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light hover:text-brand-green' }}"
                >
                    {{ __('Categories') }}
                </a>
                <a
                    href="{{ route('about') }}"
                    class="min-h-tap inline-flex cursor-pointer items-center rounded-full px-3.5 py-2 transition {{ request()->routeIs('about') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light hover:text-brand-green' }}"
                >
                    {{ __('About') }}
                </a>
                <a
                    href="{{ route('contact') }}"
                    class="min-h-tap inline-flex cursor-pointer items-center rounded-full px-3.5 py-2 transition {{ request()->routeIs('contact') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light hover:text-brand-green' }}"
                >
                    {{ __('Contact') }}
                </a>
            </nav>

            {{-- Desktop Search Bar --}}
            <form
                action="{{ route('categories.index') }}#category-products"
                method="GET"
                role="search"
                class="hidden min-w-0 flex-1 md:block md:max-w-xs lg:max-w-sm"
            >
                <label for="header-search-desktop" class="sr-only">{{ __('Search products') }}</label>
                <div class="relative flex items-center">
                    <input
                        id="header-search-desktop"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="{{ __('Search beverages, dairy, pastina, pantry...') }}"
                        class="min-h-tap w-full rounded-full border border-gray-300 bg-brand-light py-2 pl-4 pr-12 text-sm text-brand-black placeholder-brand-muted transition focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                    >
                    <button
                        type="submit"
                        aria-label="{{ __('Search') }}"
                        class="absolute right-1 inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-brand-green text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-1"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                        </svg>
                    </button>
                </div>
            </form>

            {{-- Right Actions: Language Switcher, Phone/Telegram CTA (desktop), Mobile Menu Button --}}
            <div class="flex shrink-0 items-center gap-2">
                <div
                    class="inline-flex min-h-tap items-center rounded-full border border-brand-border bg-brand-light p-1 text-xs font-semibold"
                    role="group"
                    aria-label="{{ __('Language switcher') }}"
                >
                    <a
                        href="{{ route('locale.switch', 'en') }}"
                        @if ($currentLocale === 'en') aria-current="true" @endif
                        class="inline-flex min-h-[34px] cursor-pointer items-center rounded-full px-2.5 transition {{ $currentLocale === 'en' ? 'bg-brand-green text-white shadow-sm' : 'text-brand-black hover:text-brand-green' }}"
                    >
                        EN
                    </a>
                    <a
                        href="{{ route('locale.switch', 'am') }}"
                        @if ($currentLocale === 'am') aria-current="true" @endif
                        class="inline-flex min-h-[34px] cursor-pointer items-center whitespace-nowrap rounded-full px-2.5 transition {{ $currentLocale === 'am' ? 'bg-brand-green text-white shadow-sm' : 'text-brand-black hover:text-brand-green' }}"
                    >
                        አማርኛ
                    </a>
                </div>

                @if ($primaryPhone)
                    <a
                        href="tel:{{ preg_replace('/\s+/', '', $primaryPhone) }}"
                        aria-label="{{ __('Call') }}"
                        class="hidden min-h-tap cursor-pointer items-center gap-1.5 rounded-full border border-brand-green bg-white px-3.5 text-xs font-semibold text-brand-green transition hover:bg-brand-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green lg:inline-flex"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        <span class="hidden xl:inline">{{ __('Call') }}</span>
                    </a>
                @endif

                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-label="{{ __('Toggle navigation menu') }}"
                    class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-brand-border bg-white text-brand-black transition hover:border-brand-green hover:text-brand-green focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green lg:hidden"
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

        {{-- Full-width Mobile Search Bar (375px-friendly) --}}
        <form
            action="{{ route('categories.index') }}#category-products"
            method="GET"
            role="search"
            class="mt-3 md:hidden"
        >
            <label for="header-search-mobile" class="sr-only">{{ __('Search products') }}</label>
            <div class="relative flex items-center">
                <input
                    id="header-search-mobile"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ __('Search beverages, dairy, pastina, pantry...') }}"
                    class="min-h-tap w-full rounded-full border border-gray-300 bg-brand-light py-2.5 pl-4 pr-14 text-sm text-brand-black placeholder-brand-muted transition focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                >
                <button
                    type="submit"
                    aria-label="{{ __('Search') }}"
                    class="absolute right-1 inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-brand-green text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-green"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </button>
            </div>
        </form>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-brand-border bg-white px-4 py-4 shadow-md lg:hidden"
    >
        <nav aria-label="{{ __('Navigation') }}" class="flex flex-col space-y-1 text-sm font-semibold text-brand-black">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex min-h-tap cursor-pointer items-center rounded-xl px-3.5 transition {{ request()->routeIs('home') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light' }}">{{ __('Home') }}</a>
            <a href="{{ route('categories.index') }}" @click="mobileMenuOpen = false" class="flex min-h-tap cursor-pointer items-center rounded-xl px-3.5 transition {{ request()->routeIs('categories.index') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light' }}">{{ __('Categories') }}</a>
            <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="flex min-h-tap cursor-pointer items-center rounded-xl px-3.5 transition {{ request()->routeIs('about') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light' }}">{{ __('About') }}</a>
            <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="flex min-h-tap cursor-pointer items-center rounded-xl px-3.5 transition {{ request()->routeIs('contact') ? 'bg-brand-soft text-brand-dark' : 'hover:bg-brand-light' }}">{{ __('Contact') }}</a>
        </nav>

        @if ($primaryPhone || $telegramUrl !== '')
            <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-brand-border pt-4 sm:grid-cols-2">
                @if ($primaryPhone)
                    <a
                        href="tel:{{ preg_replace('/\s+/', '', $primaryPhone) }}"
                        class="btn-secondary w-full"
                    >
                        <svg class="h-4 w-4 shrink-0 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        <span>{{ __('Call to order') }}</span>
                    </a>
                @endif
                @if ($telegramUrl !== '')
                    <a
                        href="{{ $telegramUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-primary w-full"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                        </svg>
                        <span>{{ __('Order on Telegram') }}</span>
                    </a>
                @endif
            </div>
        @endif
    </div>
</header>
