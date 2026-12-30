@component('admin.layout', ['title' => $message->subject . ' — Hulu Mart Admin', 'heading' => 'Message Thread'])
    @php
        $initialReplies = $message->replies->map(static fn ($reply): array => [
            'id' => $reply->id,
            'sender_type' => $reply->sender_type,
            'sender_name' => $reply->sender_name,
            'body' => $reply->body,
            'created_at' => $reply->created_at?->format('M j, Y g:i A'),
        ])->values();
    @endphp

    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; Back to Messages
        </a>

        <div
            x-data="{
                replies: @js($initialReplies),
                pollUrl: @js(route('admin.messages.replies', $message)),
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
            {{-- Header --}}
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-brand-border px-6 py-5 sm:px-8">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-extrabold text-brand-black">{{ $message->subject }}</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-2.5 py-0.5 text-[11px] font-bold text-brand-dark">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-brand-green" aria-hidden="true"></span>
                            <span>Live</span>
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-brand-muted">
                        From <strong class="text-brand-black">{{ $message->name }}</strong>
                        &lt;<a href="mailto:{{ $message->email }}" class="text-brand-green hover:underline">{{ $message->email }}</a>&gt;
                    </p>
                    <p class="mt-0.5 text-xs text-brand-muted">
                        Started {{ $message->created_at?->format('M j, Y g:i A') }}
                        @if ($message->access_token)
                            &bull;
                            <a href="{{ route('contact.thread', $message->access_token) }}" target="_blank" rel="noopener" class="font-semibold text-brand-green hover:underline">
                                Open customer thread link &rarr;
                            </a>
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-secondary px-3 py-1.5 text-xs">
                            Mark as {{ $message->read_at === null ? 'Read' : 'Unread' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message and all replies?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cursor-pointer rounded-full border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            {{-- Conversation Thread --}}
            <div class="space-y-4 px-6 py-6 sm:px-8">
                {{-- Original Customer Message --}}
                <div class="mr-auto max-w-[90%] rounded-2xl rounded-tl-sm border border-brand-border bg-brand-light px-4 py-3.5 sm:max-w-[80%]">
                    <div class="flex items-center justify-between gap-4 text-xs">
                        <span class="font-bold text-brand-black">{{ $message->name }} (Customer)</span>
                        <span class="text-brand-muted">{{ $message->created_at?->format('M j, Y g:i A') }}</span>
                    </div>
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black">{{ $message->message }}</p>
                </div>

                <template x-for="reply in replies" :key="reply.id">
                    <div>
                        <div
                            x-show="reply.sender_type === 'admin'"
                            class="ml-auto max-w-[90%] rounded-2xl rounded-tr-sm border border-brand-green/25 bg-brand-soft px-4 py-3.5 sm:max-w-[80%]"
                        >
                            <div class="flex items-center justify-between gap-4 text-xs">
                                <span class="font-bold text-brand-dark"><span x-text="reply.sender_name"></span> (Admin)</span>
                                <span class="text-brand-muted" x-text="reply.created_at"></span>
                            </div>
                            <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black" x-text="reply.body"></p>
                        </div>

                        <div
                            x-show="reply.sender_type !== 'admin'"
                            class="mr-auto max-w-[90%] rounded-2xl rounded-tl-sm border border-brand-border bg-brand-light px-4 py-3.5 sm:max-w-[80%]"
                        >
                            <div class="flex items-center justify-between gap-4 text-xs">
                                <span class="font-bold text-brand-black"><span x-text="reply.sender_name"></span> (Customer)</span>
                                <span class="text-brand-muted" x-text="reply.created_at"></span>
                            </div>
                            <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black" x-text="reply.body"></p>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Admin Reply Form --}}
            <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="border-t border-brand-border bg-brand-light/60 px-6 py-5 sm:px-8">
                @csrf
                <label for="body" class="block text-sm font-bold text-brand-black">Reply to {{ $message->name }}</label>
                <textarea
                    id="body"
                    name="body"
                    rows="4"
                    required
                    placeholder="Write your reply here. The customer sees it live in ~5 seconds and also receives an email when SMTP/API mail is configured."
                    class="mt-2 block w-full rounded-2xl border-gray-300 bg-white px-4 py-3 text-sm text-brand-black focus:border-brand-green focus:ring-brand-green"
                >{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-3 flex justify-end">
                    <button type="submit" class="btn-primary px-6 py-2.5 text-sm">
                        Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
@endcomponent
