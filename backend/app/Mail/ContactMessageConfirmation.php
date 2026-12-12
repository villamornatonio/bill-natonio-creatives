<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageConfirmation extends Mailable
{
    public function __construct(public ContactMessage $contactMessage)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Thanks for contacting Bill Natonio Creatives');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact.confirmation');
    }
}
