<x-storefront-layout>
    <x-slot:title>{{ $product->name }} — Hulu Mart</x-slot:title>

    @php
        $inStock = $product->stock > 0;
        $lowStock = $product->stock > 0 && $product->stock <= 5;
        $maxQuantity = max(1, (int) $product->stock);
    @endphp

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-brand-secondary">
                <a href="{{ route('home') }}" class="transition hover:text-brand-green">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('shop.index') }}" class="transition hover:text-brand-green">Shop</a>
                @if ($product->category)
                    <span aria-hidden="true">/</span>
                    <a
                        href="{{ route('shop.index', ['category' => $product->category->slug]) }}"
                        class="transition hover:text-brand-green"
                    >
                        {{ $product->category->name }}
                    </a>
                @endif
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <section
        x-data="{
            quantity: 1,
            maxStock: {{ $maxQuantity }},
            decrement() {
                if (this.quantity > 1) this.quantity--;
            },
            increment() {
                if (this.quantity < this.maxStock) this.quantity++;
            },
            clamp() {
                const parsed = parseInt(this.quantity, 10);
                if (isNaN(parsed) || parsed < 1) {
                    this.quantity = 1;
                } else if (parsed > this.maxStock) {
                    this.quantity = this.maxStock;
                } else {
                    this.quantity = parsed;
                }
            }
        }"
        class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14"
    >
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
                                {{ $product->category?->name ?? 'Hulu Mart' }}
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
                            href="{{ route('shop.index', ['category' => $product->category->slug]) }}"
                            class="inline-flex items-center rounded-full bg-brand-light px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-brand-dark transition hover:bg-brand-green hover:text-white"
                        >
                            {{ $product->category->name }}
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
                                Out of Stock
                            </span>
                        @elseif ($lowStock)
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                Low Stock ({{ $product->stock }} left)
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-brand-light px-3 py-1 text-xs font-semibold text-brand-dark">
                                In Stock ({{ $product->stock }} available)
                            </span>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-gray-100 pt-6">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-brand-secondary">Description</h2>
                        <p class="mt-2 text-sm leading-relaxed text-brand-black sm:text-base">
                            {{ $product->description ?: 'Quality everyday grocery item available at Hulu Mart.' }}
                        </p>
                    </div>
                </div>

                {{-- Quantity Selector & Add to Basket --}}
                <form action="{{ route('basket.store') }}" method="POST" class="mt-8 border-t border-gray-100 pt-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <div>
                            <label for="product-quantity" class="block text-xs font-semibold uppercase tracking-wider text-brand-secondary">
                                Quantity
                            </label>
                            <div class="mt-1.5 inline-flex items-center rounded-full border border-gray-300 bg-white">
                                <button
                                    type="button"
                                    @click="decrement()"
                                    @disabled(! $inStock)
                                    aria-label="Decrease quantity"
                                    class="px-4 py-2.5 text-sm font-bold text-brand-black transition hover:text-brand-green disabled:cursor-not-allowed disabled:opacity-40"
                                >
                                    &minus;
                                </button>
                                <input
                                    id="product-quantity"
                                    type="number"
                                    name="quantity"
                                    x-model.number="quantity"
                                    @change="clamp()"
                                    min="1"
                                    max="{{ $maxQuantity }}"
                                    @disabled(! $inStock)
                                    class="w-14 border-0 bg-transparent text-center text-sm font-bold text-brand-black focus:ring-0"
                                >
                                <button
                                    type="button"
                                    @click="increment()"
                                    @disabled(! $inStock)
                                    aria-label="Increase quantity"
                                    class="px-4 py-2.5 text-sm font-bold text-brand-black transition hover:text-brand-green disabled:cursor-not-allowed disabled:opacity-40"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        <div class="flex-1 sm:self-end">
                            <button
                                type="submit"
                                @disabled(! $inStock)
                                class="inline-flex w-full items-center justify-center rounded-full bg-brand-green px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-gray-300"
                            >
                                {{ $inStock ? 'Add to Basket' : 'Out of Stock' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Related Products --}}
        @if ($relatedProducts->isNotEmpty())
            <div class="mt-14">
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-brand-green">More From This Aisle</p>
                        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-brand-black">
                            Related Products
                        </h2>
                    </div>
                    @if ($product->category)
                        <a
                            href="{{ route('shop.index', ['category' => $product->category->slug]) }}"
                            class="text-sm font-semibold text-brand-green transition hover:text-brand-dark"
                        >
                            View all &rarr;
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
