<?php

namespace App\Services;

use App\Mail\AdminMessageReplied;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\MessageReply;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ContactMessageService
{
    /**
     * Persist a customer contact inquiry and notify the store email if configured.
     *
     * @param  array{name: string, email: string, subject: string, message: string}  $data
     */
    public function store(array $data, ?string $ipAddress = null): ContactMessage
    {
        $contactMessage = ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'ip_address' => $ipAddress,
            'access_token' => Str::random(40),
        ]);

        $this->notifyStoreEmail($contactMessage);

        return $contactMessage;
    }

    /**
     * Save an administrator reply and email the customer immediately (non-blocking on failure).
     *
     * @return array{reply: MessageReply, email_sent: bool, email_error: string|null}
     */
    public function replyAsAdmin(ContactMessage $contactMessage, string $senderName, string $body): array
    {
        $token = $contactMessage->ensureAccessToken();

        $reply = $contactMessage->replies()->create([
            'sender_type' => MessageReply::SENDER_ADMIN,
            'sender_name' => $senderName !== '' ? $senderName : 'Hulu Mart Team',
            'body' => trim($body),
        ]);

        if ($contactMessage->read_at === null) {
            $contactMessage->update(['read_at' => now()]);
        }

        $emailSent = false;
        $emailError = null;

        if (filled($contactMessage->email)) {
            try {
                Mail::to($contactMessage->email)->send(
                    new AdminMessageReplied($contactMessage, $reply, route('contact.thread', $token))
                );
                $emailSent = true;
            } catch (Throwable $exception) {
                $emailError = $exception->getMessage();

                Log::warning('Failed to send admin reply notification email.', [
                    'contact_message_id' => $contactMessage->id,
                    'reply_id' => $reply->id,
                    'error' => $emailError,
                ]);
            }
        }

        return [
            'reply' => $reply,
            'email_sent' => $emailSent,
            'email_error' => $emailError,
        ];
    }

    /**
     * Save a customer follow-up reply, mark thread unread for admin, and notify store email if configured.
     */
    public function replyAsCustomer(ContactMessage $contactMessage, string $body): MessageReply
    {
        $reply = $contactMessage->replies()->create([
            'sender_type' => MessageReply::SENDER_CUSTOMER,
            'sender_name' => $contactMessage->name,
            'body' => trim($body),
        ]);

        $contactMessage->forceFill([
            'read_at' => null,
            'updated_at' => now(),
        ])->save();

        $this->notifyStoreEmail($contactMessage);

        return $reply;
    }

    private function notifyStoreEmail(ContactMessage $contactMessage): void
    {
        $recipient = trim((string) config('hulumart.contact.email'));

        if ($recipient === '') {
            return;
        }

        try {
            Mail::to($recipient)->send(new ContactMessageReceived($contactMessage));
        } catch (Throwable $exception) {
            Log::warning('Failed to send contact notification email.', [
                'contact_message_id' => $contactMessage->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
