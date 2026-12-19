@php
    $footerCategories = \App\Models\Category::query()->active()->orderBy('id')->take(7)->get();
    $contact = config('hulumart.contact');
@endphp

<footer class="border-t border-gray-200 bg-brand-black text-gray-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-lg font-extrabold tracking-tight text-white">
                    HULU <span class="text-brand-green">MART</span>
                </p>
                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    All You Need — everyday Ethiopian supermarket essentials, fresh produce, pantry staples, and household goods priced in ETB.
                </p>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Navigation</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                    <li><a href="{{ route('shop.index') }}" class="transition hover:text-white">Shop</a></li>
                    <li><a href="{{ route('about') }}" class="transition hover:text-white">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="transition hover:text-white">Contact</a></li>
                    <li><a href="{{ route('basket.index') }}" class="transition hover:text-white">Shopping Basket</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Categories</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($footerCategories as $category)
                        <li>
                            <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="transition hover:text-white">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Orders &amp; Contact</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-400">
                    <li>Currency: Ethiopian Birr (ETB)</li>
                    <li>Payment: Cash on Delivery (COD)</li>
                    @if (! empty($contact['phone']))
                        <li>Phone: {{ $contact['phone'] }}</li>
                    @endif
                    @if (! empty($contact['email']))
                        <li>Email: {{ $contact['email'] }}</li>
                    @endif
                    @if (! empty($contact['address']))
                        <li>Address: {{ $contact['address'] }}</li>
                    @endif
                    @if (empty($contact['phone']) && empty($contact['email']) && empty($contact['address']))
                        <li><a href="{{ route('contact') }}" class="transition hover:text-white">Send us a message &rarr;</a></li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-gray-800 pt-6 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Hulu Mart. All rights reserved.</p>
            <p>All You Need.</p>
        </div>
    </div>
</footer>
