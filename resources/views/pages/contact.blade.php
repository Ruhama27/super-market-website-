<x-storefront-layout>
    <x-slot:title>Contact Us — Hulu Mart</x-slot:title>

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-brand-secondary">
                <a href="{{ route('home') }}" class="transition hover:text-brand-green">Home</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-brand-black">Contact Us</span>
            </nav>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">
                Contact HULU MART
            </h1>
            <p class="mt-2 max-w-2xl text-base text-brand-secondary">
                Have a question about an order, product availability, or store details? Send us a message below.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if (session('contact_success'))
            <div role="status" class="mb-6 rounded-2xl border border-brand-green/30 bg-white px-5 py-4 text-sm font-medium text-brand-dark shadow-sm">
                {{ session('contact_success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-bold">Please check your message details:</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Contact Information --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-lg font-extrabold text-brand-black">Store Contact Information</h2>
                    <p class="mt-1 text-xs text-brand-secondary">
                        Official store contact details are configured in <code class="rounded bg-brand-light px-1.5 py-0.5 text-[11px]">config/hulumart.php</code>.
                    </p>

                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="rounded-2xl bg-brand-light p-4">
                            <dt class="text-xs font-bold uppercase tracking-wider text-brand-dark">Phone</dt>
                            <dd class="mt-1 text-brand-black">
                                {{ $contact['phone'] ?? '[Placeholder: Add HULU_CONTACT_PHONE in .env]' }}
                            </dd>
                        </div>

                        <div class="rounded-2xl bg-brand-light p-4">
                            <dt class="text-xs font-bold uppercase tracking-wider text-brand-dark">Email</dt>
                            <dd class="mt-1 text-brand-black">
                                {{ $contact['email'] ?? '[Placeholder: Add HULU_CONTACT_EMAIL in .env]' }}
                            </dd>
                        </div>

                        <div class="rounded-2xl bg-brand-light p-4">
                            <dt class="text-xs font-bold uppercase tracking-wider text-brand-dark">Address</dt>
                            <dd class="mt-1 text-brand-black">
                                {{ $contact['address'] ?? '[Placeholder: Add HULU_CONTACT_ADDRESS in .env]' }}
                            </dd>
                        </div>

                        <div class="rounded-2xl bg-brand-light p-4">
                            <dt class="text-xs font-bold uppercase tracking-wider text-brand-dark">Opening Hours</dt>
                            <dd class="mt-1 text-brand-black">
                                {{ $contact['hours'] ?? '[Placeholder: Add HULU_CONTACT_HOURS in .env]' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-7">
                <form
                    action="{{ route('contact.submit') }}"
                    method="POST"
                    class="space-y-5 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8"
                >
                    @csrf

                    <div>
                        <h2 class="text-lg font-extrabold text-brand-black">Send Us a Message</h2>
                        <p class="mt-1 text-xs text-brand-secondary">All fields are required.</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="contact-name" class="block text-sm font-semibold text-brand-black">
                                Your Name <span class="text-red-600">*</span>
                            </label>
                            <input
                                id="contact-name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Full name"
                                class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                            >
                        </div>

                        <div>
                            <label for="contact-email" class="block text-sm font-semibold text-brand-black">
                                Email Address <span class="text-red-600">*</span>
                            </label>
                            <input
                                id="contact-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="you@example.com"
                                class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="contact-subject" class="block text-sm font-semibold text-brand-black">
                            Subject <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="contact-subject"
                            type="text"
                            name="subject"
                            value="{{ old('subject') }}"
                            required
                            placeholder="How can we help?"
                            class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >
                    </div>

                    <div>
                        <label for="contact-message" class="block text-sm font-semibold text-brand-black">
                            Message <span class="text-red-600">*</span>
                        </label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="5"
                            required
                            placeholder="Write your message here..."
                            class="mt-1.5 w-full rounded-xl border border-gray-300 bg-brand-light px-4 py-2.5 text-sm text-brand-black focus:border-brand-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-full bg-brand-green px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-green focus:ring-offset-2"
                        >
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-storefront-layout>
