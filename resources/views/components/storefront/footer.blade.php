@php
    $footerCategories = \App\Models\Category::query()->active()->orderBy('id')->take(7)->get();
    $contact = config('hulumart.contact');
    $telegramUrl = trim((string) ($contact['telegram_url'] ?? ''));
@endphp

<footer class="border-t border-gray-800 bg-brand-black text-gray-200">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14 lg:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Brand Column --}}
            <div>
                <a href="{{ route('home') }}" class="inline-flex cursor-pointer items-center gap-2.5 rounded-lg focus-visible:outline-white">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-green text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-7H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12.5 5.5c1.5-2 4-2 5 0-1 2-3.5 2-5 0z" />
                        </svg>
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span class="text-lg font-extrabold tracking-tight text-white">HULU <span class="text-emerald-400">MART</span></span>
                        <span class="text-xs font-medium text-gray-300">{{ __('All You Need') }}</span>
                    </span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-gray-300">
                    {{ __('All You Need') }} &mdash; {{ __('Browse our catalogue of beverages, cleaning supplies, dairy, general essentials, PASTINA, and pantry & grains priced in ETB.') }}
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('Quick Links') }}</h2>
                <ul class="mt-4 space-y-1 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="inline-flex min-h-[36px] cursor-pointer items-center text-gray-300 transition hover:text-white focus-visible:outline-white">
                            {{ __('Home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}" class="inline-flex min-h-[36px] cursor-pointer items-center text-gray-300 transition hover:text-white focus-visible:outline-white">
                            {{ __('Categories') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="inline-flex min-h-[36px] cursor-pointer items-center text-gray-300 transition hover:text-white focus-visible:outline-white">
                            {{ __('About Us') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="inline-flex min-h-[36px] cursor-pointer items-center text-gray-300 transition hover:text-white focus-visible:outline-white">
                            {{ __('Contact') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Categories --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('Categories') }}</h2>
                <ul class="mt-4 space-y-1 text-sm">
                    @foreach ($footerCategories as $category)
                        <li>
                            <a
                                href="{{ route('categories.index', ['category' => $category->slug]) }}#category-products"
                                class="inline-flex min-h-[36px] cursor-pointer items-center text-gray-300 transition hover:text-white focus-visible:outline-white"
                            >
                                {{ __($category->name) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Contact & Hours --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('Orders & Contact') }}</h2>
                <ul class="mt-4 space-y-3 text-sm text-gray-300">
                    @foreach ($contact['phones'] ?? [] as $phone)
                        <li>
                            <a
                                href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                                class="inline-flex cursor-pointer items-center gap-2 text-gray-200 transition hover:text-white focus-visible:outline-white"
                            >
                                <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                </svg>
                                <span>{{ $phone }}</span>
                            </a>
                        </li>
                    @endforeach

                    @if ($telegramUrl !== '')
                        <li>
                            <a
                                href="{{ $telegramUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex cursor-pointer items-center gap-2 text-gray-200 transition hover:text-white focus-visible:outline-white"
                            >
                                <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                                </svg>
                                <span>{{ __('Order on Telegram') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (! empty($contact['email']))
                        <li>
                            <a
                                href="mailto:{{ $contact['email'] }}"
                                class="inline-flex cursor-pointer items-center gap-2 text-gray-200 transition hover:text-white focus-visible:outline-white"
                            >
                                <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                                <span class="break-all">{{ $contact['email'] }}</span>
                            </a>
                        </li>
                    @endif

                    @if (! empty($contact['hours']))
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ __('Opening Hours') }}: {{ $contact['hours'] }}</span>
                        </li>
                    @endif

                    @if (! empty($contact['address']))
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <span>{{ __($contact['address']) }}</span>
                        </li>
                    @endif

                    <li>{{ __('Currency: Ethiopian Birr (ETB)') }}</li>

                    @if (! empty($contact['map_url']))
                        <li>
                            <a
                                href="{{ $contact['map_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-emerald-400 transition hover:text-white focus-visible:outline-white"
                            >
                                <span>{{ __('Open in Google Maps') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-gray-800 pt-6 text-xs text-gray-300 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Hulu Mart. {{ __('All rights reserved.') }}</p>
            <p>{{ __('All You Need') }}.</p>
        </div>
    </div>
</footer>
