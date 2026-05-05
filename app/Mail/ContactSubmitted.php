<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactSubmitted extends Mailable
{
    use Queueable, SerializesModels;


   public function __construct(
        public readonly Contact $contact // PHP 8.1+
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'رسالة اتصال جديدة من الموقع',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-submitted',
            with: [
                'contact' => $this->contact,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
