@component('admin.layout', ['title' => 'Messages — Hulu Mart Admin', 'heading' => 'Contact Messages'])
    <p class="text-sm text-brand-muted">Messages submitted through the Contact Us page.</p>

    <div class="mt-6 overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card">
        @if ($messages->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-bold text-brand-black">No messages yet</p>
                <p class="mt-1 text-sm text-brand-muted">Customer inquiries sent via the Contact page will appear here.</p>
            </div>
        @else
            <div class="divide-y divide-brand-border">
                @foreach ($messages as $message)
                    <div class="flex flex-col gap-3 px-5 py-4 transition hover:bg-brand-light/50 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('admin.messages.show', $message) }}" class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                @if ($message->read_at === null)
                                    <span class="inline-flex h-2 w-2 shrink-0 rounded-full bg-brand-green" aria-label="Unread"></span>
                                @endif
                                <p class="truncate text-sm {{ $message->read_at === null ? 'font-extrabold text-brand-black' : 'font-semibold text-brand-muted' }}">
                                    {{ $message->subject }}
                                </p>
                                @if ($message->replies_count > 0)
                                    <span class="shrink-0 rounded-full bg-brand-soft px-2 py-0.5 text-[11px] font-bold text-brand-dark">
                                        {{ $message->replies_count }} {{ \Illuminate\Support\Str::plural('reply', $message->replies_count) }}
                                    </span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-xs text-brand-muted">
                                {{ $message->name }} ({{ $message->email }}) &bull; {{ $message->created_at?->diffForHumans() }}
                            </p>
                        </a>

                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('admin.messages.show', $message) }}" class="rounded-lg border border-brand-border px-3 py-1.5 text-xs font-semibold text-brand-green hover:bg-brand-soft">
                                Open
                            </a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($messages->hasPages())
                <div class="border-t border-brand-border px-5 py-4">
                    {{ $messages->links() }}
                </div>
            @endif
        @endif
    </div>
@endcomponent
