<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DeletePreviewPDF implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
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
            if (file_exists($this->pdfPath)) {
                unlink($this->pdfPath);
                Log::info('PDF de vista previa eliminado', [
                    'path' => $this->pdfPath
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Error al eliminar PDF de vista previa', [
                'error' => $e->getMessage(),
                'path' => $this->pdfPath
            ]);
        }
    }

    /**
     * No reintentar si falla
     */
    public int $tries = 1;
}
