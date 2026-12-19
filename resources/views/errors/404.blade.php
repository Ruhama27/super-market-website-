<x-storefront-layout>
    <x-slot:title>{{ __('Page Not Found') }} — {{ __('Hulu Mart') }}</x-slot:title>

    <section class="mx-auto flex max-w-3xl flex-col items-center justify-center px-4 py-20 text-center sm:px-6 lg:px-8">
        <span class="inline-flex rounded-full bg-brand-soft px-4 py-1 text-xs font-bold uppercase tracking-wider text-brand-dark">
            404 &bull; {{ __('Not Found') }}
        </span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
            {{ __("We couldn't find that item or page") }}
        </h1>
        <p class="mt-3 max-w-md text-sm leading-relaxed text-brand-muted">
            {{ __('The product may have been removed or the link may be incorrect. Browse our supermarket catalogue to find what you need.') }}
        </p>
        <div class="mt-8 flex w-full flex-col justify-center gap-3 sm:w-auto sm:flex-row">
            <a href="{{ route('home') }}" class="btn-primary w-full sm:w-auto">
                {{ __('Back to Home') }}
            </a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full sm:w-auto">
                {{ __('Contact Us') }}
            </a>
        </div>
    </section>
</x-storefront-layout>
