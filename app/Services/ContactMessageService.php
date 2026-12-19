<?php

namespace App\Services;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
        ]);

        $recipient = trim((string) config('hulumart.contact.email'));

        if ($recipient !== '') {
            try {
                Mail::to($recipient)->queue(new ContactMessageReceived($contactMessage));
            } catch (Throwable $exception) {
                Log::warning('Failed to queue contact notification email.', [
                    'contact_message_id' => $contactMessage->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $contactMessage;
    }
}
