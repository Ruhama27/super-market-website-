<x-storefront-layout>
    <x-slot:title>Guest Checkout — Hulu Mart</x-slot:title>

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-brand-secondary">
                <a href="{{ route('home') }}" class="transition hover:text-brand-green">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('basket.index') }}" class="transition hover:text-brand-green">Basket</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black">Checkout</span>
            </nav>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                Guest Checkout
            </h1>
            <p class="mt-1 text-sm text-brand-secondary">
                Complete your delivery details below — no account required.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-bold">Please check the following:</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Checkout Form --}}
            <div class="lg:col-span-7">
                <form
                    action="{{ route('checkout.store') }}"
                    method="POST"
                    x-data="{ submitting: false }"
                    @submit="submitting = true"
                    class="space-y-6 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8"
                >
                    @csrf
                    <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">

                    <div>
                        <h2 class="text-lg font-extrabold text-brand-black">Delivery Details</h2>
                        <p class="mt-1 text-xs text-brand-secondary">We will call you on your Ethiopian mobile number to coordinate delivery.</p>
                    </div>

                    <div>
                        <label for="customer_name" class="block text-sm font-semibold text-brand-black">
                            Full Name <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="customer_name"
                            type="text"
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            required
                            placeholder="e.g., Abebe Bikila"
                            class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-brand-black">
                            Ethiopian Phone Number <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            required
                            placeholder="09XXXXXXXX or +2519XXXXXXXX"
                            class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >
                        <p class="mt-1 text-xs text-brand-secondary">Accepted formats: 09XXXXXXXX or +2519XXXXXXXX</p>
                    </div>

                    <div>
                        <label for="delivery_address" class="block text-sm font-semibold text-brand-black">
                            Delivery Address <span class="text-red-600">*</span>
                        </label>
                        <textarea
                            id="delivery_address"
                            name="delivery_address"
                            rows="3"
                            required
                            placeholder="Sub-city, neighborhood, street or landmark..."
                            class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >{{ old('delivery_address') }}</textarea>
                    </div>

                    <div>
                        <label for="delivery_notes" class="block text-sm font-semibold text-brand-black">
                            Additional Delivery Instructions <span class="text-xs font-normal text-brand-secondary">(Optional)</span>
                        </label>
                        <textarea
                            id="delivery_notes"
                            name="delivery_notes"
                            rows="2"
                            placeholder="Gate code, preferred call time, floor number..."
                            class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >{{ old('delivery_notes') }}</textarea>
                    </div>

                    {{-- Payment Method --}}
                    <div class="rounded-2xl border border-brand-green/30 bg-brand-light p-4">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-green text-xs font-bold text-white">&#10003;</span>
                            <div>
                                <p class="text-sm font-bold text-brand-black">Cash on Delivery (COD)</p>
                                <p class="mt-1 text-xs leading-relaxed text-brand-secondary">
                                    Pay in Ethiopian Birr (ETB) directly when your groceries arrive at your delivery address.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                        <a
                            href="{{ route('basket.index') }}"
                            class="text-sm font-semibold text-brand-secondary transition hover:text-brand-green"
                        >
                            &larr; Back to Basket
                        </a>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex items-center justify-center rounded-full bg-brand-green px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span x-show="!submitting">Confirm Order (Cash on Delivery)</span>
                            <span x-show="submitting" x-cloak>Placing Order...</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Order Summary --}}
            <aside class="lg:col-span-5">
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-lg font-extrabold text-brand-black">Order Summary</h2>

                    <ul class="mt-5 divide-y divide-gray-100">
                        @foreach ($summary['items'] as $item)
                            <li class="flex items-center justify-between gap-4 py-3 text-sm">
                                <div>
                                    <p class="font-semibold text-brand-black">{{ $item['product']->name }}</p>
                                    <p class="text-xs text-brand-secondary">
                                        {{ $item['quantity'] }} &times; ETB {{ number_format($item['unit_price'], 2) }}
                                    </p>
                                </div>
                                <span class="font-bold text-brand-black">
                                    ETB {{ number_format($item['subtotal'], 2) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-5 space-y-2 border-t border-gray-200 pt-5 text-sm">
                        <div class="flex justify-between text-brand-secondary">
                            <dt>Subtotal</dt>
                            <dd class="font-semibold text-brand-black">ETB {{ number_format($summary['subtotal'], 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-brand-secondary">
                            <dt>Payment</dt>
                            <dd class="font-semibold text-brand-dark">Cash on Delivery</dd>
                        </div>
                        <div class="flex items-baseline justify-between border-t border-gray-100 pt-3">
                            <dt class="text-base font-bold text-brand-black">Total</dt>
                            <dd class="text-2xl font-extrabold text-brand-green">
                                ETB {{ number_format($summary['total'], 2) }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>
    </section>
</x-storefront-layout>
