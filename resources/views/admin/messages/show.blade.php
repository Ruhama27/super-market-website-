@component('admin.layout', ['title' => $message->subject . ' — Hulu Mart Admin', 'heading' => 'Message Thread'])
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; Back to Messages
        </a>

        <div class="mt-4 overflow-hidden rounded-3xl border border-brand-border bg-white shadow-card">
            {{-- Header --}}
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-brand-border px-6 py-5 sm:px-8">
                <div>
                    <h2 class="text-xl font-extrabold text-brand-black">{{ $message->subject }}</h2>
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

                @foreach ($message->replies as $reply)
                    @if ($reply->isFromAdmin())
                        <div class="ml-auto max-w-[90%] rounded-2xl rounded-tr-sm border border-brand-green/25 bg-brand-soft px-4 py-3.5 sm:max-w-[80%]">
                            <div class="flex items-center justify-between gap-4 text-xs">
                                <span class="font-bold text-brand-dark">{{ $reply->sender_name }} (Admin)</span>
                                <span class="text-brand-muted">{{ $reply->created_at?->format('M j, Y g:i A') }}</span>
                            </div>
                            <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black">{{ $reply->body }}</p>
                        </div>
                    @else
                        <div class="mr-auto max-w-[90%] rounded-2xl rounded-tl-sm border border-brand-border bg-brand-light px-4 py-3.5 sm:max-w-[80%]">
                            <div class="flex items-center justify-between gap-4 text-xs">
                                <span class="font-bold text-brand-black">{{ $reply->sender_name }} (Customer)</span>
                                <span class="text-brand-muted">{{ $reply->created_at?->format('M j, Y g:i A') }}</span>
                            </div>
                            <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-brand-black">{{ $reply->body }}</p>
                        </div>
                    @endif
                @endforeach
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
                    placeholder="Write your reply here. The customer can see it immediately on their conversation link and will also be notified by email if mail is configured."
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
