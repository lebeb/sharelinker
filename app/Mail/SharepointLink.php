<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Document;

class SharepointLink extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $document;

    /**
     * Create a new message instance.
     */
    public function __construct($user, Document $document)
    {
        $this->user = $user;
        $this->document = $document;
    }

     public function build()
    {
        return $this->subject('Lien vers le document SharePoint')
            ->view('emails.sharepoint_link')
            ->with([
                'document' => $this->document,
            ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Sharepoint Link',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'view.name',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
