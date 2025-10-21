<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteSignedMettingDocumentPDF implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $pdfPath,
        public string $mettingDocumentCode
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Iniciando eliminación de PDF (todos los correos fueron enviados)', [
                'pdf_path' => $this->pdfPath,
                'metting_document' => $this->mettingDocumentCode,
                'delay' => '10 segundos después del último envío'
            ]);

            // Intentar eliminar el archivo
            if (file_exists($this->pdfPath)) {
                unlink($this->pdfPath);

                Log::info('PDF eliminado exitosamente después de enviar a todos los asistentes', [
                    'pdf_path' => $this->pdfPath,
                    'metting_document' => $this->mettingDocumentCode
                ]);
            } else {
                Log::warning('PDF no encontrado al intentar eliminar', [
                    'pdf_path' => $this->pdfPath,
                    'metting_document' => $this->mettingDocumentCode
                ]);
            }
        } catch (\Throwable $e) {
            // No lanzar excepción para no reintentar
            Log::error('Error al eliminar PDF', [
                'error' => $e->getMessage(),
                'pdf_path' => $this->pdfPath,
                'metting_document' => $this->mettingDocumentCode
            ]);
        }
    }

    /**
     * No reintentar si falla
     */
    public int $tries = 1;
}
