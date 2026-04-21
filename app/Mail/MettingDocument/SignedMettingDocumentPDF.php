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
use Illuminate\Support\Facades\Storage;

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

        // Intentar 1: Buscar el archivo en el filesystem local
        if (file_exists($normalizedPath)) {
            return [
                Attachment::fromPath($normalizedPath)
                    ->as('Acta_' . $this->mettingDocument->code . '.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        // Intentar 2: Buscar el archivo en S3 (si está configurado)
        try {
            $s3Path = $this->mettingDocument->code . '/' . basename($normalizedPath);
            if (Storage::disk('s3')->exists($s3Path)) {
                Log::info('Obteniendo PDF desde S3 para adjunto', [
                    's3_path' => $s3Path,
                    'meeting_document_code' => $this->mettingDocument->code
                ]);

                return [
                    Attachment::fromStorageDisk('s3', $s3Path)
                        ->as('Acta_' . $this->mettingDocument->code . '.pdf')
                        ->withMime('application/pdf'),
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('No se pudo acceder a S3 para obtener el PDF', [
                'error' => $e->getMessage(),
                'meeting_document_id' => $this->mettingDocument->id
            ]);
        }

        // Si no encuentra el archivo en ningún lugar, registrar error y continuar sin adjunto
        Log::warning('Archivo PDF no encontrado en local ni en S3', [
            'original_path' => $this->pdfPath,
            'normalized_path' => $normalizedPath,
            'meeting_document_id' => $this->mettingDocument->id,
            'meeting_document_code' => $this->mettingDocument->code
        ]);

        // Devolver array vacío para permitir que el email se envíe sin el adjunto
        return [];
    }
}
