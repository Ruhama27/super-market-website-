<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    /**
     * List submitted customer contact messages.
     */
    public function index(): View
    {
        $messages = ContactMessage::query()
            ->latest()
            ->paginate(20);

        return view('admin.messages.index', [
            'messages' => $messages,
        ]);
    }

    /**
     * Show a single contact message and mark it as read.
     */
    public function show(ContactMessage $message): View
    {
        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.messages.show', [
            'message' => $message,
        ]);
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
