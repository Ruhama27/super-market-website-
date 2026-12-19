<x-storefront-layout>
    <x-slot:title>Order Confirmed {{ $order->order_reference }} — Hulu Mart</x-slot:title>

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="flex flex-col items-center text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-light text-brand-green">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </span>

                <span class="mt-4 inline-flex rounded-full bg-brand-light px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-brand-dark">
                    Order Confirmed
                </span>

                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                    Thank you, {{ $order->customer_name }}!
                </h1>

                <p class="mt-2 max-w-lg text-sm text-brand-secondary">
                    Your order has been received and is pending confirmation. Please keep your phone available for delivery coordination.
                </p>

                <div class="mt-5 rounded-2xl border border-brand-green/30 bg-brand-light px-6 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-secondary">Order Reference</p>
                    <p class="mt-0.5 text-xl font-extrabold tracking-wide text-brand-dark">{{ $order->order_reference }}</p>
                </div>
            </div>

            {{-- Delivery & Payment Details --}}
            <div class="mt-10 grid gap-6 border-t border-gray-100 pt-8 sm:grid-cols-2">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-brand-secondary">Delivery Information</h2>
                    <dl class="mt-3 space-y-1.5 text-sm text-brand-black">
                        <div><span class="font-semibold">Customer:</span> {{ $order->customer_name }}</div>
                        <div><span class="font-semibold">Phone:</span> {{ $order->phone }}</div>
                        <div><span class="font-semibold">Address:</span> {{ $order->delivery_address }}</div>
                        @if ($order->delivery_notes)
                            <div><span class="font-semibold">Instructions:</span> {{ $order->delivery_notes }}</div>
                        @endif
                    </dl>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-brand-secondary">Payment &amp; Status</h2>
                    <dl class="mt-3 space-y-1.5 text-sm text-brand-black">
                        <div><span class="font-semibold">Payment Method:</span> Cash on Delivery (Pay in ETB on arrival)</div>
                        <div><span class="font-semibold">Status:</span> {{ ucfirst($order->status) }}</div>
                    </dl>
                </div>
            </div>

            {{-- Ordered Items --}}
            <div class="mt-8 border-t border-gray-100 pt-8">
                <h2 class="text-xs font-bold uppercase tracking-wider text-brand-secondary">Ordered Items</h2>

                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($order->items as $item)
                        <li class="flex items-center justify-between gap-4 py-3 text-sm">
                            <div>
                                <p class="font-semibold text-brand-black">{{ $item->product_name }}</p>
                                <p class="text-xs text-brand-secondary">
                                    {{ $item->quantity }} &times; ETB {{ number_format((float) $item->unit_price, 2) }}
                                </p>
                            </div>
                            <span class="font-bold text-brand-black">
                                ETB {{ number_format((float) $item->subtotal, 2) }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-5 flex items-baseline justify-between border-t border-gray-200 pt-4">
                    <span class="text-base font-bold text-brand-black">Total (Cash on Delivery)</span>
                    <span class="text-2xl font-extrabold text-brand-green">
                        ETB {{ number_format((float) $order->total, 2) }}
                    </span>
                </div>
            </div>

            <div class="mt-10 flex justify-center">
                <a
                    href="{{ route('shop.index') }}"
                    class="inline-flex items-center rounded-full bg-brand-green px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-dark"
                >
                    Return to Shop
                </a>
            </div>
        </div>
    </section>
</x-storefront-layout>
