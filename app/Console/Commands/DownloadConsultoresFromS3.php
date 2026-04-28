<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DownloadConsultoresFromS3 extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 's3:download-consultores
                            {--prefix=CONSULTORES : Carpeta origen en S3}
                            {--target=CONSULTORES : Carpeta destino en storage/app}
                            {--overwrite : Sobrescribe archivos locales existentes}';

    /**
     * The console command description.
     */
    protected $description = 'Descarga una carpeta completa de S3 hacia storage local sin borrar archivos locales';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $prefix = trim((string) $this->option('prefix'));
        $targetRoot = trim((string) $this->option('target'));
        $overwrite = (bool) $this->option('overwrite');

        if ($prefix === '') {
            $this->error('La opción --prefix no puede ir vacía.');

            return self::FAILURE;
        }

        if ($targetRoot === '') {
            $targetRoot = $prefix;
        }

        $s3 = Storage::disk('s3');
        $local = Storage::disk('local');

        $this->info("Buscando archivos en S3 dentro de: {$prefix}");

        $files = $s3->allFiles($prefix);

        if (empty($files)) {
            $this->warn('No se encontraron archivos para descargar.');

            return self::SUCCESS;
        }

        $downloaded = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($files as $s3Path) {
            $relativePath = ltrim((string) substr($s3Path, strlen($prefix)), '/');
            $localPath = trim($targetRoot, '/');

            if ($relativePath !== '') {
                $localPath .= '/'.$relativePath;
            }

            if (! $overwrite && $local->exists($localPath)) {
                $this->line("Omitido (existe): {$localPath}");
                $skipped++;
                continue;
            }

            $stream = $s3->readStream($s3Path);

            if (! is_resource($stream)) {
                $this->error("No se pudo leer desde S3: {$s3Path}");
                $errors++;
                continue;
            }

            $directory = dirname($localPath);
            if ($directory !== '.' && ! $local->exists($directory)) {
                $local->makeDirectory($directory);
            }

            $written = $local->writeStream($localPath, $stream);
            fclose($stream);

            if (! $written) {
                $this->error("No se pudo guardar localmente: {$localPath}");
                $errors++;
                continue;
            }

            $this->line("Descargado: {$localPath}");
            $downloaded++;
        }

        $this->newLine();
        $this->info('Proceso finalizado.');
        $this->line("Descargados: {$downloaded}");
        $this->line("Omitidos: {$skipped}");
        $this->line("Errores: {$errors}");

        return $errors > 0 ? self::FAILURE : self::SUCCESS;
    }
}
