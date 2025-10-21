<?php

namespace App\Mail\MettingDocument;

use App\Models\MettingDocument\MettingDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SignedMettingDocumentPDF extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public string $pdfPath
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
        // Normalizar la ruta del PDF (convertir todas las barras a barras del sistema)
        $normalizedPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $this->pdfPath);

        // Verificar que el archivo existe antes de adjuntarlo
        if (!file_exists($normalizedPath)) {
            Log::error('Archivo PDF no encontrado para adjuntar al correo', [
                'original_path' => $this->pdfPath,
                'normalized_path' => $normalizedPath,
                'meeting_document_id' => $this->mettingDocument->id
            ]);

            throw new \Exception("Archivo PDF no encontrado: {$normalizedPath}");
        }

        return [
            Attachment::fromPath($normalizedPath)
                ->as('Acta_' . $this->mettingDocument->code . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
