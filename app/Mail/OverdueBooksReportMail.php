<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OverdueBooksReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pdf;

    public function __construct($pdf)
    {
        $this->pdf = $pdf;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Daily Overdue Books Report',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reports.overdue', // A simple Blade view for the email body
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn() => $this->pdf->output(), 'OverdueReport.pdf')
                ->withMime('application/pdf'),
        ];
    }
}