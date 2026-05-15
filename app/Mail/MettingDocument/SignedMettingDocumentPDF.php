<?php

namespace App\Mail\MettingDocument;

use App\Models\MettingDocument\MettingDocument;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SignedMettingDocumentPDF extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    private $pdfContent = null;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public string $pdfPath = '',
        public bool $isAcoficum = false
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Acta de Reunión Firmada - ' . $this->mettingDocument->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.metting-document.signed-document',
            with: [
                'mettingDocument' => $this->mettingDocument,
                'isAcoficum' => $this->isAcoficum,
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
        try {
            // Generar el PDF on-the-fly desde la vista
            $pdf = Pdf::loadView('pdf.metting-document-signed', [
                'mettingDocument' => $this->mettingDocument,
                'isAcoficum' => $this->isAcoficum,
            ]);
            $pdf->setPaper('a4', 'portrait');

            return [
                Attachment::fromData(
                    fn() => $pdf->output(),
                    'Acta_' . $this->mettingDocument->code . '.pdf'
                )->withMime('application/pdf'),
            ];
        } catch (\Throwable $e) {
            Log::error('Error al generar PDF para adjunto', [
                'error' => $e->getMessage(),
                'meeting_document_id' => $this->mettingDocument->id,
                'meeting_document_code' => $this->mettingDocument->code,
                'trace' => $e->getTraceAsString()
            ]);

            // Continuar sin adjunto si hay error
            return [];
        }
    }
}
