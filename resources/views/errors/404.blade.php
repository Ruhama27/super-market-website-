<x-storefront-layout>
    <x-slot:title>Page Not Found — Hulu Mart</x-slot:title>

    <section class="mx-auto flex max-w-3xl flex-col items-center justify-center px-4 py-20 text-center sm:px-6 lg:px-8">
        <span class="inline-flex rounded-full bg-brand-light px-4 py-1 text-xs font-bold uppercase tracking-wider text-brand-dark">
            404 &bull; Not Found
        </span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
            We couldn't find that item or page
        </h1>
        <p class="mt-3 max-w-md text-sm leading-relaxed text-brand-secondary">
            The product may have been removed or the link may be incorrect. Browse our supermarket catalogue to find what you need.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center rounded-full bg-brand-green px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark"
            >
                {{ __('Back to Home') }}
            </a>
            <a
                href="{{ route('contact') }}"
                class="inline-flex items-center rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-brand-black transition hover:border-brand-green hover:text-brand-green"
            >
                {{ __('Contact Us') }}
            </a>
        </div>
    </section>
</x-storefront-layout>
