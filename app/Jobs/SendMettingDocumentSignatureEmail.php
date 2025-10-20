<?php

namespace App\Jobs;

use App\Mail\MettingDocument\MettingDocumentSignatureRequest;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendMettingDocumentSignatureEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public Assistant $assistant
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Generar un token único para este asistente y documento
        $signatureToken = $this->generateSignatureToken();

        // Enviar el correo
        Mail::to($this->assistant->email)
            ->send(new MettingDocumentSignatureRequest(
                $this->mettingDocument,
                $this->assistant,
                $signatureToken
            ));
    }

    /**
     * Generate a unique signature token for the assistant and meeting document
     */
    private function generateSignatureToken(): string
    {
        return encrypt([
            'metting_document_id' => $this->mettingDocument->id,
            'assistant_id' => $this->assistant->id,
            'timestamp' => now()->timestamp,
            'hash' => Str::random(32)
        ]);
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
