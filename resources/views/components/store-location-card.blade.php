@php
    $contact = config('hulumart.contact');
    $embedQuery = urlencode(($contact['location_name'] ?? 'Haile Hotel') . ', Debre Birhan, Ethiopia');
@endphp

<div class="overflow-hidden rounded-3xl border border-brand-border bg-white shadow-card">
    {{-- Green Header Banner --}}
    <div class="flex flex-col items-center justify-center bg-brand-green px-6 py-9 text-center text-white sm:py-10">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15">
            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
            </svg>
        </span>
        <p class="mt-3 text-lg font-extrabold tracking-tight">{{ __('Debre Birhan Branch') }}</p>
    </div>

    {{-- Card Body --}}
    <div class="p-5 sm:p-8">
        <h3 class="break-words text-xl font-extrabold text-brand-green">
            HULU MART &mdash; {{ __($contact['location_name']) }}
        </h3>

        <p class="mt-3 flex items-start gap-2.5 text-sm text-brand-black">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-green" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
            </svg>
            <span>
                <span class="font-medium">{{ $contact['address'] }}</span>
                <span class="mt-0.5 block text-xs text-brand-muted">ሀይሌ ሆቴል ደብረ ብርሃን ምድር ቤት</span>
            </span>
        </p>

        <ul class="mt-4 space-y-2 text-sm text-brand-muted">
            @foreach ($contact['phones'] ?? [] as $phone)
                <li class="flex items-center gap-2.5">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-brand-green" aria-hidden="true"></span>
                    <a
                        href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                        class="inline-flex min-h-[32px] cursor-pointer items-center font-semibold text-brand-black transition hover:text-brand-green"
                    >
                        {{ $phone }}
                    </a>
                </li>
            @endforeach

            @if (! empty($contact['hours']))
                <li class="flex items-center gap-2.5">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-brand-green" aria-hidden="true"></span>
                    <span>{{ __('Opening Hours') }}: {{ $contact['hours'] }}</span>
                </li>
            @endif

            <li class="flex items-center gap-2.5">
                <span class="h-2 w-2 shrink-0 rounded-full bg-brand-green" aria-hidden="true"></span>
                <span>{{ __('Beverages, cleaning, dairy, general, PASTINA & pantry staples') }}</span>
            </li>
        </ul>

        {{-- Embedded Google Map --}}
        <div class="mt-6 overflow-hidden rounded-2xl border border-brand-border bg-brand-light">
            <iframe
                title="{{ __('Hulu Mart Store Location Map') }}"
                src="https://maps.google.com/maps?q={{ $embedQuery }}&t=&z=16&ie=UTF8&iwloc=&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="h-56 w-full border-0 sm:h-64"
                allowfullscreen
            ></iframe>
        </div>

        {{-- View on Google Maps Button --}}
        @if (! empty($contact['map_url']))
            <div class="mt-5">
                <a
                    href="{{ $contact['map_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-primary w-full rounded-xl py-3.5"
                >
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ __('View on Google Maps') }}</span>
                </a>
            </div>
        @endif
    </div>
</div>
