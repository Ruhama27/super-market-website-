<x-storefront-layout>
    <x-slot:title>Shopping Basket — Hulu Mart</x-slot:title>

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-brand-secondary">
                <a href="{{ route('home') }}" class="transition hover:text-brand-green">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('shop.index') }}" class="transition hover:text-brand-green">Shop</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black">Basket</span>
            </nav>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                        Your Shopping Basket
                    </h1>
                    <p class="mt-1 text-sm text-brand-secondary">
                        Review your selected groceries before proceeding to Cash on Delivery checkout.
                    </p>
                </div>

                @if ($summary['items']->isNotEmpty())
                    <form action="{{ route('basket.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-full border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-brand-black transition hover:border-red-500 hover:text-red-600"
                        >
                            Clear Basket
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($summary['items']->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center shadow-sm">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-light text-brand-green">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </span>
                <h2 class="mt-4 text-xl font-bold text-brand-black">Your basket is empty</h2>
                <p class="mt-1.5 max-w-md text-sm text-brand-secondary">
                    Explore our fresh produce, dairy, bakery, pantry staples, and drinks to start building your order.
                </p>
                <a
                    href="{{ route('shop.index') }}"
                    class="mt-6 inline-flex items-center rounded-full bg-brand-green px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-dark"
                >
                    Browse Products
                </a>
            </div>
        @else
            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Basket Items --}}
                <div class="space-y-4 lg:col-span-8">
                    @foreach ($summary['items'] as $item)
                        @php
                            $product = $item['product'];
                            $qty = $item['quantity'];
                        @endphp
                        <div class="flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-4">
                                <a
                                    href="{{ route('products.show', $product) }}"
                                    class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-brand-light"
                                >
                                    @if ($product->image_path)
                                        <img
                                            src="{{ Storage::url($product->image_path) }}"
                                            alt="{{ $product->name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <svg class="h-7 w-7 text-brand-green" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25" />
                                        </svg>
                                    @endif
                                </a>

                                <div>
                                    @if ($product->category)
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-green">
                                            {{ $product->category->name }}
                                        </p>
                                    @endif
                                    <h2 class="mt-0.5 text-base font-bold text-brand-black">
                                        <a href="{{ route('products.show', $product) }}" class="transition hover:text-brand-green">
                                            {{ $product->name }}
                                        </a>
                                    </h2>
                                    <p class="mt-1 text-sm text-brand-secondary">
                                        ETB {{ number_format($item['unit_price'], 2) }} each &bull; {{ $product->stock }} in stock
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-4 sm:justify-end">
                                {{-- Quantity Controls --}}
                                <div class="flex items-center gap-1.5">
                                    <form action="{{ route('basket.update', $product) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $qty - 1 }}">
                                        <button
                                            type="submit"
                                            aria-label="Decrease quantity for {{ $product->name }}"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-gray-300 bg-white text-sm font-bold text-brand-black transition hover:border-brand-green hover:text-brand-green"
                                        >
                                            &minus;
                                        </button>
                                    </form>

                                    <span class="w-9 text-center text-sm font-bold text-brand-black">{{ $qty }}</span>

                                    <form action="{{ route('basket.update', $product) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $qty + 1 }}">
                                        <button
                                            type="submit"
                                            @disabled($qty >= $product->stock)
                                            aria-label="Increase quantity for {{ $product->name }}"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-gray-300 bg-white text-sm font-bold text-brand-black transition hover:border-brand-green hover:text-brand-green disabled:cursor-not-allowed disabled:opacity-40"
                                        >
                                            +
                                        </button>
                                    </form>
                                </div>

                                {{-- Line Subtotal --}}
                                <div class="min-w-[110px] text-right">
                                    <p class="text-base font-extrabold text-brand-black">
                                        ETB {{ number_format($item['subtotal'], 2) }}
                                    </p>
                                </div>

                                {{-- Remove --}}
                                <form action="{{ route('basket.destroy', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        aria-label="Remove {{ $product->name }}"
                                        class="rounded-full p-2 text-brand-secondary transition hover:bg-red-50 hover:text-red-600"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <aside class="lg:col-span-4">
                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-extrabold text-brand-black">Order Summary</h2>

                        <dl class="mt-5 space-y-3 border-b border-gray-100 pb-5 text-sm">
                            <div class="flex justify-between text-brand-secondary">
                                <dt>Items ({{ $summary['total_quantity'] }})</dt>
                                <dd class="font-semibold text-brand-black">ETB {{ number_format($summary['subtotal'], 2) }}</dd>
                            </div>
                            <div class="flex justify-between text-brand-secondary">
                                <dt>Payment Method</dt>
                                <dd class="font-semibold text-brand-dark">Cash on Delivery</dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex items-baseline justify-between">
                            <span class="text-base font-bold text-brand-black">Total</span>
                            <span class="text-2xl font-extrabold text-brand-green">
                                ETB {{ number_format($summary['total'], 2) }}
                            </span>
                        </div>

                        <div class="mt-6 space-y-3">
                            <a
                                href="{{ route('checkout.index') }}"
                                class="inline-flex w-full items-center justify-center rounded-full bg-brand-green px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-dark"
                            >
                                Proceed to Checkout
                            </a>
                            <a
                                href="{{ route('shop.index') }}"
                                class="inline-flex w-full items-center justify-center rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-brand-black transition hover:border-brand-green hover:text-brand-green"
                            >
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </section>
</x-storefront-layout>
