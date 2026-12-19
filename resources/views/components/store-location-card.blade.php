@php
    $contact = config('hulumart.contact');
    $embedQuery = urlencode('Haile Hotel, Debre Birhan, Ethiopia');
@endphp

<div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
    {{-- Green Header Banner --}}
    <div class="flex flex-col items-center justify-center bg-brand-green px-6 py-10 text-center text-white">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15">
            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-7H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
            </svg>
        </span>
        <p class="mt-3 text-lg font-extrabold tracking-tight">{{ __('Debre Birhan Branch') }}</p>
    </div>

    {{-- Card Body --}}
    <div class="p-6 sm:p-8">
        <h3 class="text-xl font-extrabold text-brand-green">
            HULU MART &mdash; {{ __($contact['location_name']) }}
        </h3>

        <p class="mt-3 flex items-start gap-2 text-sm text-brand-black">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-green" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
            </svg>
            <span>
                <span class="font-medium">{{ $contact['address'] }}</span>
                <span class="block text-xs text-brand-secondary">ሀይሌ ሆቴል ደብረ ብርሃን ምድር ቤት</span>
            </span>
        </p>

        <ul class="mt-4 space-y-2 text-sm text-brand-secondary">
            @foreach ($contact['phones'] as $phone)
                <li class="flex items-center gap-2.5">
                    <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="font-semibold text-brand-black transition hover:text-brand-green">
                        {{ $phone }}
                    </a>
                </li>
            @endforeach
            <li class="flex items-center gap-2.5">
                <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                <span>{{ __('Fresh produce, pantry, dairy & everyday essentials') }}</span>
            </li>
        </ul>

        {{-- Embedded Google Map --}}
        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-brand-light">
            <iframe
                title="{{ __('Hulu Mart Store Location Map') }}"
                src="https://maps.google.com/maps?q={{ $embedQuery }}&t=&z=16&ie=UTF8&iwloc=&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="h-56 w-full border-0"
                allowfullscreen
            ></iframe>
        </div>

        {{-- View on Google Maps Button --}}
        <div class="mt-5">
            <a
                href="{{ $contact['map_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-green px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
            >
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                </svg>
                <span>{{ __('View on Google Maps') }}</span>
            </a>
        </div>
    </div>
</div>
