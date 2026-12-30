<x-storefront-layout>
    <x-slot:title>{{ $message->subject }} — {{ __('Conversation') }} — Hulu Mart</x-slot:title>

    @php
        $initialReplies = $message->replies->map(static fn ($reply): array => [
            'id' => $reply->id,
            'sender_type' => $reply->sender_type,
            'sender_name' => $reply->isFromAdmin() ? __('Hulu Mart Team') : $reply->sender_name,
            'body' => $reply->body,
            'created_at' => $reply->created_at?->format('M j, Y g:i A'),
        ])->values();
    @endphp

    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <a href="{{ route('contact') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; {{ __('Back to Contact Us') }}
        </a>

        <div
            x-data="{
                replies: @js($initialReplies),
                pollUrl: @js(route('contact.thread.messages', $message->access_token)),
                timer: null,
                async refresh() {
                    try {
                        const res = await fetch(this.pollUrl, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (Array.isArray(data.replies)) {
                            this.replies = data.replies;
                        }
                    } catch (e) {}
                },
                init() {
                    this.timer = setInterval(() => this.refresh(), 5000);
                }
            }"
            class="mt-4 overflow-hidden rounded-3xl border border-brand-border bg-white shadow-card"
        >
            {{-- Thread Header --}}
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-brand-border bg-brand-light px-6 py-5 sm:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-green">{{ __('Your Conversation with Hulu Mart') }}</p>
                    <h1 class="mt-1 text-xl font-extrabold tracking-tight text-brand-black sm:text-2xl">{{ $message->subject }}</h1>
                    <p class="mt-1 text-xs text-brand-muted">
                        {{ __('Bookmark this private link so you can check back for replies anytime.') }}
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-brand-dark shadow-sm ring-1 ring-brand-border">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-brand-green" aria-hidden="true"></span>
                    <span>{{ __('Live') }}</span>
                </span>
            </div>

            {{-- Success Notice --}}
            @if (session('reply_success'))
                <div role="status" class="mx-6 mt-5 rounded-2xl border border-brand-green/30 bg-brand-soft px-4 py-3 text-sm font-semibold text-brand-dark sm:mx-8">
                    {{ session('reply_success') }}
                </div>
            @endif

            {{-- Messages Thread --}}
            <div class="space-y-4 px-6 py-6 sm:px-8">
                {{-- Original Customer Message --}}
                <div class="ml-auto max-w-[90%] rounded-2xl rounded-tr-sm border border-brand-green/20 bg-brand-soft px-4 py-3.5 sm:max-w-[80%]">
                    <div class="flex items-center justify-between gap-4 text-xs">
                        <span class="font-bold text-brand-dark">{{ $message->name }}</span>
                        <span class="text-brand-muted">{{ $message->created_at?->format('M j, Y g:i A') }}</span>
                    </div>
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black">{{ $message->message }}</p>
                </div>

                {{-- Live Replies (auto-updates every 5s) --}}
                <template x-for="reply in replies" :key="reply.id">
                    <div>
                        <div
                            x-show="reply.sender_type === 'admin'"
                            class="mr-auto max-w-[90%] rounded-2xl rounded-tl-sm border border-brand-border bg-brand-light px-4 py-3.5 sm:max-w-[80%]"
                        >
                            <div class="flex items-center justify-between gap-4 text-xs">
                                <span class="inline-flex items-center gap-1.5 font-bold text-brand-green">
                                    <span class="h-2 w-2 rounded-full bg-brand-green" aria-hidden="true"></span>
                                    <span x-text="reply.sender_name"></span>
                                </span>
                                <span class="text-brand-muted" x-text="reply.created_at"></span>
                            </div>
                            <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black" x-text="reply.body"></p>
                        </div>

                        <div
                            x-show="reply.sender_type !== 'admin'"
                            class="ml-auto max-w-[90%] rounded-2xl rounded-tr-sm border border-brand-green/20 bg-brand-soft px-4 py-3.5 sm:max-w-[80%]"
                        >
                            <div class="flex items-center justify-between gap-4 text-xs">
                                <span class="font-bold text-brand-dark" x-text="reply.sender_name"></span>
                                <span class="text-brand-muted" x-text="reply.created_at"></span>
                            </div>
                            <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black" x-text="reply.body"></p>
                        </div>
                    </div>
                </template>

                <p
                    x-show="replies.length === 0"
                    class="rounded-2xl border border-dashed border-gray-300 bg-brand-light px-4 py-5 text-center text-xs text-brand-muted"
                >
                    {{ __('No replies yet. Our team will respond here soon.') }}
                </p>
            </div>

            {{-- Customer Reply Form --}}
            <form method="POST" action="{{ route('contact.thread.reply', $message->access_token) }}" class="border-t border-brand-border bg-brand-light/60 px-6 py-5 sm:px-8">
                @csrf
                <label for="body" class="block text-sm font-bold text-brand-black">{{ __('Send a Follow-up Message') }}</label>
                <textarea
                    id="body"
                    name="body"
                    rows="3"
                    required
                    placeholder="{{ __('Write your message to Hulu Mart...') }}"
                    class="mt-2 block w-full rounded-2xl border-gray-300 bg-white px-4 py-3 text-sm text-brand-black focus:border-brand-green focus:ring-brand-green"
                >{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-3 flex justify-end">
                    <button type="submit" class="btn-primary px-6 py-2.5 text-sm">
                        {{ __('Send Reply') }}
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-storefront-layout>
