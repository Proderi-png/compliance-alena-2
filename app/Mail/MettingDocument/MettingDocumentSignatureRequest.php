<?php

namespace App\Mail\MettingDocument;

use App\Models\MettingDocument\MettingDocument;
use App\Models\MettingDocument\Assistant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MettingDocumentSignatureRequest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public Assistant $assistant,
        public string $signatureToken,
        public ?string $previewPdfPath = null,
        public string $fromEmail = 'noreply@notificaciones.compliance.proderi.com'
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->fromEmail),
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
                'isAcoficum' => $this->fromEmail === 'notificacion@notificaciones.acoficum.org',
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
        $attachments = [];

        // Adjuntar PDF de vista previa si está disponible
        if ($this->previewPdfPath && file_exists($this->previewPdfPath)) {
            $attachments[] = Attachment::fromPath($this->previewPdfPath)
                ->as('Acta_Reunion_Vista_Previa_' . $this->mettingDocument->code . '.pdf')
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}
