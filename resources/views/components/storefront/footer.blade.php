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
                    {{ __('All You Need') }} — {{ __('everyday Ethiopian supermarket essentials, fresh produce, pantry staples, and household goods priced in ETB.') }}
                </p>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">{{ __('Navigation') }}</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="transition hover:text-white">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('home') }}#categories" class="transition hover:text-white">{{ __('Categories') }}</a></li>
                    <li><a href="{{ route('about') }}" class="transition hover:text-white">{{ __('About Us') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="transition hover:text-white">{{ __('Contact') }}</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">{{ __('Categories') }}</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($footerCategories as $category)
                        <li>
                            <a href="{{ route('home', ['category' => $category->slug]) }}#featured-products" class="transition hover:text-white">
                                {{ __($category->name) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">{{ __('Orders & Contact') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-400">
                    <li>{{ __('Currency: Ethiopian Birr (ETB)') }}</li>
                    @foreach ($contact['phones'] ?? [] as $phone)
                        <li>
                            <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="transition hover:text-white">
                                {{ $phone }}
                            </a>
                        </li>
                    @endforeach
                    @if (! empty($contact['email']))
                        <li>
                            <a href="mailto:{{ $contact['email'] }}" class="transition hover:text-white">
                                {{ $contact['email'] }}
                            </a>
                        </li>
                    @endif
                    @if (! empty($contact['hours']))
                        <li>{{ __('Opening Hours') }}: {{ $contact['hours'] }}</li>
                    @endif
                    @if (! empty($contact['address']))
                        <li>{{ __($contact['address']) }}</li>
                    @endif
                    @if (! empty($contact['map_url']))
                        <li>
                            <a href="{{ $contact['map_url'] }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-white">
                                {{ __('Open in Google Maps') }} &rarr;
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-gray-800 pt-6 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Hulu Mart. {{ __('All rights reserved.') }}</p>
            <p>{{ __('All You Need') }}.</p>
        </div>
    </div>
</footer>
