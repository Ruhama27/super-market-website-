<x-storefront-layout>
    <x-slot:title>{{ $product->name }} — {{ __('Hulu Mart') }}</x-slot:title>

    @php
        $inStock = $product->stock > 0;
        $lowStock = $product->stock > 0 && $product->stock <= 5;
        $telegramUrl = trim((string) config('hulumart.contact.telegram_url'));
        $primaryPhone = config('hulumart.contact.phones.0');
        $telegramOrderUrl = $telegramUrl !== ''
            ? rtrim($telegramUrl, '/') . (str_contains($telegramUrl, '?') ? '&' : '?') . 'text=' . rawurlencode('I want to order: ' . $product->name)
            : null;
    @endphp

    {{-- Breadcrumb --}}
    <section class="border-b border-brand-border bg-white">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-brand-muted">
                <a href="{{ route('home') }}" class="inline-flex min-h-[32px] cursor-pointer items-center transition hover:text-brand-green">{{ __('Home') }}</a>
                @if ($product->category)
                    <span aria-hidden="true">/</span>
                    <a
                        href="{{ route('categories.index', ['category' => $product->category->slug]) }}#category-products"
                        class="inline-flex min-h-[32px] cursor-pointer items-center transition hover:text-brand-green"
                    >
                        {{ __($product->category->name) }}
                    </a>
                @endif
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black break-words">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8 lg:py-14">
        <div class="grid gap-8 rounded-3xl border border-brand-border bg-white p-5 shadow-card sm:p-8 lg:grid-cols-12 lg:gap-12 lg:p-10">
            {{-- Large Product Image --}}
            <div class="lg:col-span-6">
                <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
                    @if ($product->image_path)
                        <img
                            src="{{ Storage::url($product->image_path) }}"
                            alt="{{ $product->name }}"
                            width="800"
                            height="600"
                            fetchpriority="high"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center bg-brand-light p-8 text-center">
                            <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white text-brand-green shadow-card ring-1 ring-brand-border">
                                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </span>
                            <span class="mt-3 text-sm font-semibold text-brand-muted">
                                {{ __('Image coming soon') }}
                            </span>
                            @if ($product->category)
                                <span class="mt-1 text-xs text-brand-muted">
                                    {{ __($product->category->name) }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Product Info & Order Actions --}}
            <div class="flex min-w-0 flex-col justify-between lg:col-span-6">
                <div>
                    @if ($product->category)
                        <a
                            href="{{ route('categories.index', ['category' => $product->category->slug]) }}#category-products"
                            class="inline-flex cursor-pointer items-center rounded-full bg-brand-soft px-3.5 py-1 text-xs font-semibold text-brand-dark transition hover:bg-brand-green hover:text-white"
                        >
                            {{ __($product->category->name) }}
                        </a>
                    @endif

                    <h1 class="mt-4 break-words text-2xl font-extrabold leading-tight tracking-tight text-brand-black sm:text-3xl lg:text-4xl">
                        {{ $product->name }}
                    </h1>

                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <span class="text-3xl font-extrabold tabular-nums text-brand-green">
                            ETB {{ number_format((float) $product->price, 2) }}
                        </span>

                        @if (! $inStock)
                            <span class="inline-flex items-center rounded-full bg-brand-black px-3 py-1 text-xs font-semibold text-white">
                                {{ __('Out of Stock') }}
                            </span>
                        @elseif ($lowStock)
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">
                                {{ __('Low Stock') }} ({{ $product->stock }})
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold text-brand-dark">
                                {{ __('In Stock') }} ({{ $product->stock }} {{ __('available') }})
                            </span>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-brand-border pt-6">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-brand-muted">{{ __('Description') }}</h2>
                        <p class="mt-2 max-w-prose text-sm leading-relaxed text-brand-black sm:text-base">
                            {{ $product->description ?: 'Quality everyday grocery item available at Hulu Mart.' }}
                        </p>
                    </div>
                </div>

                {{-- Telegram & Call Order Buttons --}}
                <div class="mt-8 border-t border-brand-border pt-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        @if ($telegramOrderUrl)
                            <a
                                href="{{ $telegramOrderUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-primary w-full px-7 py-3.5 sm:w-auto"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                                </svg>
                                <span>{{ __('Order on Telegram') }}</span>
                            </a>
                        @endif

                        @if ($primaryPhone)
                            <a
                                href="tel:{{ preg_replace('/\s+/', '', $primaryPhone) }}"
                                class="{{ $telegramOrderUrl ? 'btn-secondary border-brand-green text-brand-green' : 'btn-primary' }} w-full px-7 py-3.5 sm:w-auto"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                </svg>
                                <span>{{ __('Call to order') }}</span>
                            </a>
                        @endif
                    </div>

                    <div class="mt-4">
                        <a
                            href="{{ route('categories.index') }}"
                            class="inline-flex min-h-[36px] cursor-pointer items-center gap-1.5 text-sm font-semibold text-brand-muted transition hover:text-brand-green"
                        >
                            <span aria-hidden="true">&larr;</span>
                            <span>{{ __('Browse All Products') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if ($relatedProducts->isNotEmpty())
            <div class="mt-12 sm:mt-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('More From This Aisle') }}</p>
                        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black">
                            {{ __('Related Products') }}
                        </h2>
                    </div>
                    @if ($product->category)
                        <a
                            href="{{ route('categories.index', ['category' => $product->category->slug]) }}#category-products"
                            class="inline-flex min-h-[36px] cursor-pointer items-center gap-1 text-sm font-semibold text-brand-green transition hover:text-brand-dark"
                        >
                            <span>{{ __('View all') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-storefront-layout>
