<x-storefront-layout>
    <x-slot:title>{{ __('Contact Us') }} — {{ __('Hulu Mart') }}</x-slot:title>

    {{-- Header & Breadcrumb --}}
    <section class="border-b border-brand-border bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-brand-muted">
                <a href="{{ route('home') }}" class="inline-flex min-h-[32px] cursor-pointer items-center transition hover:text-brand-green">{{ __('Home') }}</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black">{{ __('Contact Us') }}</span>
            </nav>

            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                {{ __('Contact Us') }}
            </h1>
            <p class="mt-2 max-w-prose text-sm leading-relaxed text-brand-muted sm:text-base">
                {{ __('Have a question about an order, product availability, or store details? Send us a message below.') }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        {{-- Success Message --}}
        @if (session('contact_success'))
            <div role="status" class="mb-6 flex flex-col gap-3 rounded-2xl border border-brand-green/30 bg-brand-soft px-5 py-4 text-sm font-medium text-brand-dark shadow-card sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p>{{ session('contact_success') }}</p>
                        @if (session('contact_thread_url'))
                            <p class="mt-1 text-xs text-brand-muted">{{ __('Save your private conversation link to read replies from Hulu Mart and send follow-up messages.') }}</p>
                        @endif
                    </div>
                </div>
                @if (session('contact_thread_url'))
                    <a href="{{ session('contact_thread_url') }}" class="btn-primary shrink-0 self-start px-5 py-2 text-xs sm:self-auto">
                        {{ __('Open Conversation') }} &rarr;
                    </a>
                @endif
            </div>
        @endif

        {{-- Error Summary --}}
        @if ($errors->any())
            <div role="alert" class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div>
                    <p class="font-bold">{{ __('Please check your message details:') }}</p>
                    <ul class="mt-1.5 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Contact Information Card --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8">
                    <h2 class="text-lg font-extrabold text-brand-black">{{ __('Store Contact Information') }}</h2>

                    <dl class="mt-6 space-y-4 text-sm">
                        @if (! empty($contact['phones']))
                            <div class="rounded-2xl bg-brand-light p-4">
                                <dt class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-dark">
                                    <svg class="h-4 w-4 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    </svg>
                                    <span>{{ __('Phone') }}</span>
                                </dt>
                                <dd class="mt-2 space-y-1 font-semibold text-brand-black">
                                    @foreach ($contact['phones'] as $phone)
                                        <div>
                                            <a
                                                href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                                                class="inline-flex min-h-[32px] cursor-pointer items-center transition hover:text-brand-green"
                                            >
                                                {{ $phone }}
                                            </a>
                                        </div>
                                    @endforeach
                                </dd>
                            </div>
                        @endif

                        @if (! empty($contact['address']))
                            <div class="rounded-2xl bg-brand-light p-4">
                                <dt class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-dark">
                                    <svg class="h-4 w-4 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                    <span>{{ __('Address') }}</span>
                                </dt>
                                <dd class="mt-2 text-brand-black">
                                    @if (! empty($contact['location_name']))
                                        <div class="font-semibold">{{ __($contact['location_name']) }}</div>
                                    @endif
                                    <div>{{ __($contact['address']) }}</div>
                                    @if (! empty($contact['map_url']))
                                        <a
                                            href="{{ $contact['map_url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mt-2 inline-flex min-h-[32px] cursor-pointer items-center gap-1.5 text-xs font-bold text-brand-green underline hover:text-brand-dark"
                                        >
                                            <span>{{ __('Open in Google Maps') }}</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    @endif
                                </dd>
                            </div>
                        @endif

                        @if (! empty($contact['email']))
                            <div class="rounded-2xl bg-brand-light p-4">
                                <dt class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-dark">
                                    <svg class="h-4 w-4 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                    <span>{{ __('Email') }}</span>
                                </dt>
                                <dd class="mt-2 break-all text-brand-black">
                                    <a href="mailto:{{ $contact['email'] }}" class="cursor-pointer transition hover:text-brand-green">
                                        {{ $contact['email'] }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        @if (! empty($contact['hours']))
                            <div class="rounded-2xl bg-brand-light p-4">
                                <dt class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-dark">
                                    <svg class="h-4 w-4 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ __('Opening Hours') }}</span>
                                </dt>
                                <dd class="mt-2 text-brand-black">{{ $contact['hours'] }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-7">
                <form
                    action="{{ route('contact.submit') }}"
                    method="POST"
                    x-data="{ submitting: false }"
                    @submit="submitting = true"
                    class="space-y-5 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8"
                    novalidate
                >
                    @csrf

                    {{-- Honeypot anti-spam field --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="contact-website">Website</label>
                        <input
                            id="contact-website"
                            type="text"
                            name="website"
                            value=""
                            tabindex="-1"
                            autocomplete="off"
                        >
                    </div>

                    <div>
                        <h2 class="text-lg font-extrabold text-brand-black">{{ __('Send Us a Message') }}</h2>
                        <p class="mt-1 text-xs text-brand-muted">{{ __('All fields are required.') }}</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="contact-name" class="block text-sm font-semibold text-brand-black">
                                {{ __('Your Name') }} <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="contact-name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autocomplete="name"
                                placeholder="{{ __('Full name') }}"
                                @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror
                                class="hm-input mt-1.5 @error('name') border-red-500 bg-red-50/40 focus:border-red-600 focus:ring-red-200 @enderror"
                            >
                            @error('name')
                                <p id="contact-name-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="block text-sm font-semibold text-brand-black">
                                {{ __('Email Address') }} <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="contact-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="you@example.com"
                                @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror
                                class="hm-input mt-1.5 @error('email') border-red-500 bg-red-50/40 focus:border-red-600 focus:ring-red-200 @enderror"
                            >
                            @error('email')
                                <p id="contact-email-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-subject" class="block text-sm font-semibold text-brand-black">
                            {{ __('Subject') }} <span class="text-red-700" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="contact-subject"
                            type="text"
                            name="subject"
                            value="{{ old('subject') }}"
                            required
                            placeholder="{{ __('How can we help?') }}"
                            @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror
                            class="hm-input mt-1.5 @error('subject') border-red-500 bg-red-50/40 focus:border-red-600 focus:ring-red-200 @enderror"
                        >
                        @error('subject')
                            <p id="contact-subject-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-message" class="block text-sm font-semibold text-brand-black">
                            {{ __('Message') }} <span class="text-red-700" aria-hidden="true">*</span>
                        </label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="5"
                            required
                            placeholder="{{ __('Write your message here...') }}"
                            @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror
                            class="hm-input mt-1.5 @error('message') border-red-500 bg-red-50/40 focus:border-red-600 focus:ring-red-200 @enderror"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p id="contact-message-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="btn-primary w-full px-8 py-3.5 sm:w-auto"
                        >
                            <span x-show="!submitting">{{ __('Send Message') }}</span>
                            <span x-show="submitting" x-cloak>{{ __('Sending...') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Store Location & Embedded Map Card --}}
        <div class="mt-12 sm:mt-16">
            <div class="mx-auto max-w-4xl">
                <x-store-location-card />
            </div>
        </div>
    </section>
</x-storefront-layout>
