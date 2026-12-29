<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MessageReplyRequest;
use App\Models\ContactMessage;
use App\Services\ContactMessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    /**
     * List submitted customer contact messages with reply counts.
     */
    public function index(): View
    {
        $messages = ContactMessage::query()
            ->withCount('replies')
            ->latest()
            ->paginate(20);

        return view('admin.messages.index', [
            'messages' => $messages,
        ]);
    }

    /**
     * Show a single contact message thread and mark it as read.
     */
    public function show(ContactMessage $message): View
    {
        $message->ensureAccessToken();
        $message->load('replies');

        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.messages.show', [
            'message' => $message,
        ]);
    }

    /**
     * Send an administrator reply to a customer message thread.
     */
    public function reply(ContactMessage $message, MessageReplyRequest $request, ContactMessageService $contactMessages): RedirectResponse
    {
        $contactMessages->replyAsAdmin(
            $message,
            (string) ($request->user()?->name ?? 'Hulu Mart Team'),
            $request->validated('body')
        );

        return redirect()
            ->route('admin.messages.show', $message)
            ->with('status', 'Reply sent to customer.');
    }

    /**
     * Toggle a message's read/unread state.
     */
    public function toggleRead(ContactMessage $message): RedirectResponse
    {
        $message->update([
            'read_at' => $message->read_at === null ? now() : null,
        ]);

        return back()->with('status', 'Message status updated.');
    }

    /**
     * Delete a contact message permanently.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('status', 'Message deleted.');
    }
}
