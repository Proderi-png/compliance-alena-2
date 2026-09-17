<?php

namespace App\Jobs;

use App\Mail\MettingDocument\MettingDocumentSignatureRequest;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use App\Jobs\DeletePreviewPDF;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class SendMettingDocumentSignatureEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public MettingDocument $mettingDocument,
        public Assistant $assistant,
        public string $fromEmail = 'noreply@notificaciones.compliance.proderi.com'
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Generar un token único para este asistente y documento
            $signatureToken = $this->generateSignatureToken();

            // Generar PDF de vista previa (sin firmas)
            $previewPdfPath = $this->generatePreviewPdf();

            // Enviar el correo con el PDF adjunto
            Mail::to($this->assistant->email)
                ->send(new MettingDocumentSignatureRequest(
                    $this->mettingDocument,
                    $this->assistant,
                    $signatureToken,
                    $previewPdfPath,
                    $this->fromEmail
                ));

            // Programar la eliminación del PDF de vista previa después de 2 minutos
            // Esto asegura que el correo ya se haya enviado completamente
            if ($previewPdfPath) {
                DeletePreviewPDF::dispatch($previewPdfPath)
                    ->delay(now()->addMinutes(2));

                Log::info('Programada eliminación de PDF de vista previa en 2 minutos', [
                    'path' => $previewPdfPath,
                    'assistant' => $this->assistant->email
                ]);
            }

        } catch (\Throwable $e) {
            Log::error('Error al enviar solicitud de firma con PDF', [
                'error' => $e->getMessage(),
                'metting_document' => $this->mettingDocument->id,
                'assistant' => $this->assistant->email
            ]);
            throw $e;
        }
    }

    /**
     * Generate preview PDF without signatures
     */
    private function generatePreviewPdf(): ?string
    {
        try {
            // Generar el PDF de vista previa
            $pdf = Pdf::loadView('pdf.metting-document-preview', [
                'mettingDocument' => $this->mettingDocument,
                'isAcoficum' => $this->fromEmail === 'notificacion@notificaciones.acoficum.org',
            ]);
            $pdf->setPaper('a4', 'portrait');

            // Guardar el PDF temporalmente
            $pdfFileName = 'preview_' . $this->mettingDocument->code . '_' . $this->assistant->id . '_' . time() . '.pdf';
            $pdfPath = storage_path('app/pdfs/previews/' . $pdfFileName);

            // Crear directorio si no existe
            if (!file_exists(storage_path('app/pdfs/previews'))) {
                mkdir(storage_path('app/pdfs/previews'), 0755, true);
            }

            // Guardar el PDF
            $pdf->save($pdfPath);

            Log::info('PDF de vista previa generado', [
                'path' => $pdfPath,
                'metting_document' => $this->mettingDocument->code,
                'assistant' => $this->assistant->email
            ]);

            return $pdfPath;

        } catch (\Throwable $e) {
            Log::error('Error al generar PDF de vista previa', [
                'error' => $e->getMessage(),
                'metting_document' => $this->mettingDocument->id,
                'assistant' => $this->assistant->email
            ]);
            return null; // Continuar sin PDF si falla
        }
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
