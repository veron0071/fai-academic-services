<?php

namespace App\Mail;

use App\Models\AcademicServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ServiceCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AcademicServiceRequest $serviceRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Dokumen Terbit: ' . $this->serviceRequest->service_name . ' - #' . $this->serviceRequest->ticket_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.service_completed',
        );
    }
}
