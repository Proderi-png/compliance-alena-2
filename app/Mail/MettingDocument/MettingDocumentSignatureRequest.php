<?php

namespace App\Mail\MettingDocument;

use App\Models\MettingDocument\MettingDocument;
use App\Models\MettingDocument\Assistant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MettingDocumentSignatureRequest extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public Assistant $assistant,
        public string $signatureToken
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Solicitud de Firma - Acta de Reunión ' . $this->mettingDocument->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.metting-document.signature-request',
            with: [
                'mettingDocument' => $this->mettingDocument,
                'assistant' => $this->assistant,
                'signatureToken' => $this->signatureToken,
                'acceptUrl' => route('metting-documents.signature.process', ['token' => base64_encode($this->signatureToken . '|approve')]),
                'rejectUrl' => route('metting-documents.signature.process', ['token' => base64_encode($this->signatureToken . '|reject')]),
            ]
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
