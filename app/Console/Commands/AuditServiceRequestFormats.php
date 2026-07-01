<?php

namespace App\Console\Commands;

use App\Models\ServiceRequestModel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class AuditServiceRequestFormats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'service-request:audit-formats {--disk= : Disco a verificar (por defecto usa env(STORAGE))}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica (solo lectura) que las rutas guardadas en formats de cada solicitud existan realmente en el disco de almacenamiento';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $disk = $this->option('disk') ?: env('STORAGE', 'local');

        $this->info("Auditando ServiceRequestModel.formats contra el disco '{$disk}'...");

        $missing = [];
        $checked = 0;

        ServiceRequestModel::whereNotNull('formats')
            ->select('id', 'code', 'formats')
            ->chunkById(200, function ($chunk) use (&$missing, &$checked, $disk) {
                foreach ($chunk as $serviceRequest) {
                    foreach ((array) $serviceRequest->formats as $field => $value) {
                        foreach ($this->flattenPaths($value) as $path) {
                            $checked++;

                            if (! Storage::disk($disk)->exists($path)) {
                                $missing[] = [
                                    'id'    => $serviceRequest->id,
                                    'code'  => $serviceRequest->code,
                                    'field' => $field,
                                    'path'  => $path,
                                ];
                            }
                        }
                    }
                }
            });

        $this->newLine();
        $this->info("Rutas verificadas: {$checked}");
        $this->info('Rutas no encontradas en disco: ' . count($missing));

        if ($missing) {
            $this->table(['ID', 'Código', 'Campo', 'Ruta'], $missing);
        }

        return self::SUCCESS;
    }

    /**
     * @return array<int, string>
     */
    private function flattenPaths(mixed $value): array
    {
        if (is_string($value) && $value !== '') {
            return [$value];
        }

        if (is_array($value)) {
            return array_values(array_filter($value, fn ($item) => is_string($item) && $item !== ''));
        }

        return [];
    }
}
