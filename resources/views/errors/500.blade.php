<x-storefront-layout>
    <x-slot:title>{{ __('Something Went Wrong') }} — {{ __('Hulu Mart') }}</x-slot:title>

    <section class="mx-auto flex max-w-3xl flex-col items-center justify-center px-4 py-20 text-center sm:px-6 lg:px-8">
        <span class="inline-flex rounded-full bg-brand-soft px-4 py-1 text-xs font-bold uppercase tracking-wider text-brand-dark">
            500 &bull; {{ __('Server Error') }}
        </span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
            {{ __('Something went wrong on our end') }}
        </h1>
        <p class="mt-3 max-w-md text-sm leading-relaxed text-brand-muted">
            {{ __('Please try refreshing the page or return to the Hulu Mart storefront.') }}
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
