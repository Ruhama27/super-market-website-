@component('admin.layout', ['title' => $message->subject . ' — Hulu Mart Admin', 'heading' => 'Message Details'])
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; Back to Messages
        </a>

        <div class="mt-4 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-brand-border pb-5">
                <div>
                    <h2 class="text-xl font-extrabold text-brand-black">{{ $message->subject }}</h2>
                    <p class="mt-1 text-sm text-brand-muted">
                        From <strong class="text-brand-black">{{ $message->name }}</strong>
                        &lt;<a href="mailto:{{ $message->email }}" class="text-brand-green hover:underline">{{ $message->email }}</a>&gt;
                    </p>
                    <p class="mt-0.5 text-xs text-brand-muted">
                        Received {{ $message->created_at?->format('M j, Y g:i A') }}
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
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cursor-pointer rounded-full border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-brand-black">{{ $message->message }}</div>
        </div>
    </div>
@endcomponent
