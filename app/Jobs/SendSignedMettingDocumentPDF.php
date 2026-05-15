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

    public ?string $pdfPath = null;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public Assistant $assistant,
        ?string $pdfPath = null,
        public bool $isAcoficum = false
    ) {
        $this->pdfPath = $pdfPath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Enviar el correo con el PDF adjunto
            // El PDF se genera on-the-fly en el Mailable::attachments()
            Mail::to($this->assistant->email)
                ->send(new SignedMettingDocumentPDF($this->mettingDocument, isAcoficum: $this->isAcoficum));

            Log::info('Correo con PDF enviado exitosamente', [
                'assistant' => $this->assistant->email,
                'metting_document' => $this->mettingDocument->code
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
