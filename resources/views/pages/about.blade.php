<x-storefront-layout>
    <x-slot:title>About Us — Hulu Mart</x-slot:title>

    {{-- Header --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-brand-secondary">
                <a href="{{ route('home') }}" class="transition hover:text-brand-green">Home</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black">About Us</span>
            </nav>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                {{ __('About HULU MART') }}
            </h1>
            <p class="mt-2 max-w-2xl text-base text-brand-secondary">
                All You Need — a modern Ethiopian supermarket built for clear, convenient everyday grocery shopping.
            </p>
        </div>
    </section>

    {{-- Our Story & Introduction --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-10 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl bg-brand-light">
                    <img
                        src="{{ asset('images/about-supermarket.jpg') }}"
                        alt="Hulu Mart supermarket produce aisle"
                        class="aspect-[4/3] w-full object-cover"
                    >
                </div>
            </div>

            <div class="lg:col-span-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('Our Story') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Designed Around Everyday Households') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-brand-secondary sm:text-base">
                    Hulu Mart brings together essential grocery categories — from fresh fruits and vegetables, dairy, and daily bakery to Ethiopian pantry staples, drinks, and household products — in one clean, easy-to-use online storefront.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-brand-secondary sm:text-base">
                    Every item is priced transparently in Ethiopian Birr (ETB) with real-time stock visibility and straightforward Cash on Delivery guest checkout, so you can shop without creating an account.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a
                        href="{{ route('home') }}#featured-products"
                        class="inline-flex items-center rounded-full bg-brand-green px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark"
                    >
                        {{ __('Browse Products') }}
                    </a>
                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center rounded-full border border-gray-300 px-6 py-3 text-sm font-semibold text-brand-black transition hover:border-brand-green hover:text-brand-green"
                    >
                        {{ __('Contact Us') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission, Vision, and Core Values --}}
    <section class="border-y border-gray-200 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl border border-gray-200 bg-brand-light p-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Mission') }}</p>
                    <h3 class="mt-2 text-lg font-extrabold text-brand-black">{{ __('Simple Daily Shopping') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-brand-secondary">
                        To provide quality groceries and household essentials with clear ETB pricing and a stress-free online ordering experience.
                    </p>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-brand-light p-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Vision') }}</p>
                    <h3 class="mt-2 text-lg font-extrabold text-brand-black">{{ __('Trusted Local Supermarket') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-brand-secondary">
                        To be a reliable everyday supermarket destination where customers find everything they need in one place.
                    </p>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-brand-light p-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Core Values') }}</p>
                    <h3 class="mt-2 text-lg font-extrabold text-brand-black">{{ __('Quality & Transparency') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-brand-secondary">
                        Fresh selection, honest stock availability, clear ETB pricing, and respectful service on every order.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Shopping Experience --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-8 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">Shopping Experience</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    From Shelf to Doorstep in Four Simple Steps
                </h2>
                <ol class="mt-6 space-y-4 text-sm text-brand-black">
                    <li class="flex items-start gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-green text-xs font-bold text-white">1</span>
                        <span>Explore our seven organized supermarket categories or search by product name.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-green text-xs font-bold text-white">2</span>
                        <span>Add groceries to your basket and adjust quantities anytime.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-green text-xs font-bold text-white">3</span>
                        <span>Enter your name, Ethiopian phone number, and delivery address at guest checkout.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-green text-xs font-bold text-white">4</span>
                        <span>Receive your order reference and pay with Cash on Delivery.</span>
                    </li>
                </ol>
            </div>

            <div class="grid grid-cols-2 gap-4 lg:col-span-7">
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                    <img src="{{ asset('images/gallery-produce.jpg') }}" alt="Fresh fruits and vegetables" loading="lazy" class="aspect-[4/3] w-full object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                    <img src="{{ asset('images/gallery-bakery-dairy.jpg') }}" alt="Fresh bread, milk, and eggs" loading="lazy" class="aspect-[4/3] w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- Store Location & Contact --}}
    <section class="border-t border-gray-200 bg-white py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('Visit Our Store') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">
                    {{ __('Location & Contact') }}
                </h2>
            </div>

            <x-store-location-card />
        </div>
    </section>
</x-storefront-layout>
