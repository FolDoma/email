<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InfoEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $name, $qr_code, $file_path;

    public function __construct(string $name, $qr_code, $file_path)
    {
        $this->name = $name;
        $this->qr_code = $qr_code;
        $this->file_path = $file_path;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Jedlik GólyaTábor',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.info',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [Attachment::fromPath($this->file_path)->as('GólyaTábor infók.docx')];
    }
}
