<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\MessageReply;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminMessageReplied extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactMessage $contactMessage,
        public MessageReply $reply,
        public string $threadUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Re: '.$this->contactMessage->subject.' — Hulu Mart',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-message-replied',
        );
    }
}
