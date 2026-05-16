<?php

namespace App\Mail;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * IncidentReportedMail - sent to the user who filed an incident report.
 */
class IncidentReportedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Incident $incident, public User $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Incident Report Received – Campus Shield');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.incident_reported');
    }

    public function attachments(): array
    {
        return [];
    }
}
