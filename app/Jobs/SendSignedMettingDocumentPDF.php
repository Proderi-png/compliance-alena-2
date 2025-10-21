<?php

namespace App\Jobs;

use App\Mail\MettingDocument\SignedMettingDocumentPDF;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendSignedMettingDocumentPDF implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public Assistant $assistant,
        public string $pdfPath
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Enviar el correo con el PDF adjunto
            Mail::to($this->assistant->email)
                ->send(new SignedMettingDocumentPDF(
                    $this->mettingDocument,
                    $this->pdfPath
                ));

            Log::info('Correo con PDF enviado exitosamente', [
                'assistant' => $this->assistant->email,
                'metting_document' => $this->mettingDocument->code,
                'pdf_path' => $this->pdfPath
            ]);

        } catch (\Throwable $e) {
            Log::error('Error al enviar PDF del acta', [
                'error' => $e->getMessage(),
                'metting_document' => $this->mettingDocument->id,
                'assistant' => $this->assistant->id,
                'assistant_email' => $this->assistant->email
            ]);
            throw $e;
        }
    }

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 5;

    /**
     * The number of seconds to wait before retrying the job.
     * Incrementa el tiempo de espera con cada intento.
     */
    public function backoff(): array
    {
        return [10, 30, 60]; // 10s, 30s, 60s
    }

    /**
     * Determine if the job should be retried based on the exception.
     */
    public function shouldRetry(\Throwable $exception): bool
    {
        // Reintentar en caso de timeout o problemas de conexión SMTP
        return $exception instanceof \Symfony\Component\Mailer\Exception\TransportException;
    }
}
