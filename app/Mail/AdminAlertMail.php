<?php

namespace App\Mail;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * AdminAlertMail - sent to admin when a new incident is reported.
 */
class AdminAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Incident $incident) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '⚠️ New Incident Reported – Campus Shield Admin Alert');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin_alert');
    }

    public function attachments(): array
    {
        return [];
    }
}
