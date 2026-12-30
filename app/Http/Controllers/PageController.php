<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Http\Requests\MessageReplyRequest;
use App\Models\ContactMessage;
use App\Services\ContactMessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the About Us page.
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Display the Contact Us page.
     */
    public function contact(): View
    {
        return view('pages.contact', [
            'contact' => config('hulumart.contact'),
        ]);
    }

    /**
     * Handle a validated Contact Us form submission.
     */
    public function submitContact(ContactMessageRequest $request, ContactMessageService $contactMessages): RedirectResponse
    {
        $contactMessage = $contactMessages->store($request->validated(), $request->ip());

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you for reaching out to Hulu Mart. Your message has been received.')
            ->with('contact_thread_url', route('contact.thread', $contactMessage->access_token));
    }

    /**
     * Display a customer's private conversation thread with Hulu Mart.
     */
    public function showThread(string $token): View
    {
        $contactMessage = ContactMessage::query()
            ->with('replies')
            ->where('access_token', $token)
            ->firstOrFail();

        return view('pages.contact-thread', [
            'message' => $contactMessage,
        ]);
    }

    /**
     * Store a customer follow-up reply in their conversation thread.
     */
    public function replyThread(string $token, MessageReplyRequest $request, ContactMessageService $contactMessages): RedirectResponse
    {
        $contactMessage = ContactMessage::query()
            ->where('access_token', $token)
            ->firstOrFail();

        $contactMessages->replyAsCustomer($contactMessage, $request->validated('body'));

        return redirect()
            ->route('contact.thread', $token)
            ->with('reply_success', 'Your reply has been sent to Hulu Mart.');
    }

    /**
     * Return replies as JSON for lightweight live polling on the customer conversation page.
     */
    public function threadMessages(string $token): JsonResponse
    {
        $contactMessage = ContactMessage::query()
            ->with('replies')
            ->where('access_token', $token)
            ->firstOrFail();

        return response()->json([
            'replies' => $contactMessage->replies->map(static fn ($reply): array => [
                'id' => $reply->id,
                'sender_type' => $reply->sender_type,
                'sender_name' => $reply->isFromAdmin() ? __('Hulu Mart Team') : $reply->sender_name,
                'body' => $reply->body,
                'created_at' => $reply->created_at?->format('M j, Y g:i A'),
            ])->values()->all(),
        ]);
    }
}
