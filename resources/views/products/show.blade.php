<x-storefront-layout>
    <x-slot:title>{{ $product->name }} — Hulu Mart</x-slot:title>

    @php
        $inStock = $product->stock > 0;
        $lowStock = $product->stock > 0 && $product->stock <= 5;
    @endphp

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-brand-secondary">
                <a href="{{ route('home') }}" class="transition hover:text-brand-green">{{ __('Home') }}</a>
                @if ($product->category)
                    <span aria-hidden="true">/</span>
                    <a
                        href="{{ route('home', ['category' => $product->category->slug]) }}#featured-products"
                        class="transition hover:text-brand-green"
                    >
                        {{ __($product->category->name) }}
                    </a>
                @endif
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid gap-10 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-10 lg:grid-cols-12">
            {{-- Product Image --}}
            <div class="lg:col-span-6">
                <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl border border-gray-200 bg-brand-light">
                    @if ($product->image_path)
                        <img
                            src="{{ Storage::url($product->image_path) }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-brand-light to-white p-8 text-center">
                            <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white text-brand-green shadow-sm ring-1 ring-gray-200">
                                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                            </span>
                            <span class="mt-3 text-xs font-semibold uppercase tracking-wider text-brand-secondary">
                                {{ $product->category?->name ? __($product->category->name) : 'Hulu Mart' }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Product Info --}}
            <div class="flex flex-col justify-between lg:col-span-6">
                <div>
                    @if ($product->category)
                        <a
                            href="{{ route('home', ['category' => $product->category->slug]) }}#featured-products"
                            class="inline-flex items-center rounded-full bg-brand-light px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-brand-dark transition hover:bg-brand-green hover:text-white"
                        >
                            {{ __($product->category->name) }}
                        </a>
                    @endif

                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                        {{ $product->name }}
                    </h1>

                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <span class="text-3xl font-extrabold text-brand-green">
                            ETB {{ number_format((float) $product->price, 2) }}
                        </span>

                        @if (! $inStock)
                            <span class="inline-flex items-center rounded-full bg-gray-900 px-3 py-1 text-xs font-semibold text-white">
                                {{ __('Out of Stock') }}
                            </span>
                        @elseif ($lowStock)
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                {{ __('Low Stock') }} ({{ $product->stock }})
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-brand-light px-3 py-1 text-xs font-semibold text-brand-dark">
                                {{ __('In Stock') }} ({{ $product->stock }} {{ __('available') }})
                            </span>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-gray-100 pt-6">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-brand-secondary">{{ __('Description') }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-brand-black sm:text-base">
                            {{ $product->description ?: 'Quality everyday grocery item available at Hulu Mart.' }}
                        </p>
                    </div>
                </div>

                @php
                    $telegramUrl = trim((string) config('hulumart.contact.telegram_url'));
                    $primaryPhone = config('hulumart.contact.phones.0');
                    $telegramOrderUrl = $telegramUrl !== ''
                        ? rtrim($telegramUrl, '/') . (str_contains($telegramUrl, '?') ? '&' : '?') . 'text=' . rawurlencode('I want to order: ' . $product->name)
                        : null;
                @endphp

                <div class="mt-8 border-t border-gray-100 pt-6 flex flex-wrap gap-3">
                    @if ($telegramOrderUrl)
                        <a
                            href="{{ $telegramOrderUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-green px-7 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
                        >
                            <span>{{ __('Order on Telegram') }}</span>
                        </a>
                    @endif

                    @if ($primaryPhone)
                        <a
                            href="tel:{{ preg_replace('/\s+/', '', $primaryPhone) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-brand-green bg-white px-7 py-3 text-sm font-semibold text-brand-green transition hover:bg-brand-light focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
                        >
                            <span>{{ __('Call to order') }}</span>
                        </a>
                    @endif

                    <a
                        href="{{ route('home') }}#featured-products"
                        class="inline-flex items-center justify-center rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-brand-black transition hover:border-brand-green hover:text-brand-green"
                    >
                        {{ __('Browse All Products') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if ($relatedProducts->isNotEmpty())
            <div class="mt-14">
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ __('More From This Aisle') }}</p>
                        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black">
                            {{ __('Related Products') }}
                        </h2>
                    </div>
                    @if ($product->category)
                        <a
                            href="{{ route('home', ['category' => $product->category->slug]) }}#featured-products"
                            class="text-sm font-semibold text-brand-green transition hover:text-brand-dark"
                        >
                            {{ __('View all') }} &rarr;
                        </a>
                    @endif
                </div>

                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-storefront-layout>
