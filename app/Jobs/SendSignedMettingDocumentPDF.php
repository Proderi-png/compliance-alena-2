<?php

namespace App\Jobs;

use App\Mail\MettingDocument\SignedMettingDocumentPDF;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SendSignedMettingDocumentPDF implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
        // Enviar el correo con el PDF adjunto
        try {
            Mail::to($this->assistant->email)
                ->send(new SignedMettingDocumentPDF(
                    $this->mettingDocument,
                    $this->pdfPath
                ));

            // Si el envío fue exitoso, intentar eliminar el archivo PDF
            try {
                // Variables de configuración
                $shouldDelete = env('DELETE_PDFS_AFTER_SEND', true);
                if (is_string($shouldDelete)) {
                    $shouldDelete = filter_var($shouldDelete, FILTER_VALIDATE_BOOLEAN);
                }

                $shouldArchiveToS3 = env('ARCHIVE_PDFS_TO_S3', false);
                if (is_string($shouldArchiveToS3)) {
                    $shouldArchiveToS3 = filter_var($shouldArchiveToS3, FILTER_VALIDATE_BOOLEAN);
                }
                $archiveDisk = env('ARCHIVE_PDFS_TO_S3_DISK', 's3');

                // Soporte para rutas absolutas y relativas
                $path = $this->pdfPath;
                $isStoragePath = Str::startsWith($path, storage_path());
                $relative = null;

                if ($isStoragePath) {
                    $relative = ltrim(str_replace(storage_path('app'), '', $path), DIRECTORY_SEPARATOR);
                }

                // Si se desea archivar a S3, intentarlo primero
                $archived = false;
                if ($shouldArchiveToS3) {
                    try {
                        $disk = Storage::disk($archiveDisk);
                        $s3Directory = 'ComplianceAlena/pdfs';

                        // Asegurar que el directorio existe en S3 (crear si no existe)
                        if (!$disk->exists($s3Directory)) {
                            $disk->makeDirectory($s3Directory);
                            Log::info('Directorio creado en S3', ['directory' => $s3Directory, 'disk' => $archiveDisk]);
                        }

                        if ($isStoragePath && $relative && Storage::exists($relative)) {
                            // Leer stream desde disk local
                            $stream = Storage::readStream($relative);
                            if ($stream !== false) {
                                $basename = basename($relative);
                                $destination = $s3Directory . '/' . $basename;
                                $disk->writeStream($destination, $stream);
                                if (is_resource($stream)) {
                                    fclose($stream);
                                }
                                $archived = true;
                                Log::info('PDF archivado a disco ' . $archiveDisk, ['local' => $relative, 'remote' => $destination]);
                            }
                        } else {
                            // Si es ruta absoluta, intentar leer con fopen
                            if (file_exists($path)) {
                                $stream = fopen($path, 'r');
                                if ($stream !== false) {
                                    $basename = basename($path);
                                    $destination = $s3Directory . '/' . $basename;
                                    $disk->writeStream($destination, $stream);
                                    if (is_resource($stream)) {
                                        fclose($stream);
                                    }
                                    $archived = true;
                                    Log::info('PDF archivado a disco ' . $archiveDisk, ['local' => $path, 'remote' => $destination]);
                                }
                            }
                        }
                    } catch (\Throwable $e) {
                        $archived = false;
                        Log::error('Fallo al archivar PDF a S3: ' . $e->getMessage(), ['path' => $path, 'disk' => $archiveDisk]);
                    }
                }

                // Si no se archivó a S3 o no se requiere archivado, proceder con eliminación local según configuración
                if ($shouldDelete) {
                    // Si se solicitó archivado y éste falló, no borrar local para no perder el archivo
                    if ($shouldArchiveToS3 && !$archived) {
                        Log::warning('Se omitió la eliminación local porque el archivado a S3 falló.', ['path' => $path]);
                    } else {
                        try {
                            if ($isStoragePath && $relative) {
                                if (Storage::exists($relative)) {
                                    Storage::delete($relative);
                                }
                            } else {
                                if (file_exists($path)) {
                                    @unlink($path);
                                }
                            }
                        } catch (\Throwable $e) {
                            Log::warning('No se pudo eliminar el PDF tras envío: ' . $e->getMessage(), ['path' => $path]);
                        }
                    }
                } else {
                    Log::info('Omisión de eliminación de PDF por configuración DELETE_PDFS_AFTER_SEND=false', ['path' => $path]);
                }
            } catch (\Throwable $e) {
                // No interrumpir el flujo si falla la eliminación/archivado
                Log::warning('Error en el proceso post-envío de PDF: ' . $e->getMessage(), ['path' => $this->pdfPath]);
            }

        } catch (\Throwable $e) {
            // Lanzar excepción para que el job pueda reintentarse según la configuración
            Log::error('Error al enviar PDF del acta: ' . $e->getMessage(), ['mettingDocument' => $this->mettingDocument->id, 'assistant' => $this->assistant->id]);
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
