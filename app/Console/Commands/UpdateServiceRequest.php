<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateServiceRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'service-request:updateUserCounterparty';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualiza user_id en service_requests usando kredit.json';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $kreditPath = storage_path('app/kredit.json');
        $consolidadoPath = storage_path('app/services_request_consolidado.json');

        if (! file_exists($kreditPath)) {
            $this->error('Archivo kredit no encontrado: ' . $kreditPath);

            return 1;
        }

        if (! file_exists($consolidadoPath)) {
            $this->error('Archivo consolidado no encontrado: ' . $consolidadoPath);

            return 1;
        }

        $kredit = json_decode((string) file_get_contents($kreditPath), true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($kredit)) {
            $this->error('El archivo kredit.json es inválido: ' . json_last_error_msg());

            return 1;
        }

        $requests = json_decode((string) file_get_contents($consolidadoPath), true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($requests)) {
            $this->error('El archivo services_request_consolidado.json es inválido: ' . json_last_error_msg());

            return 1;
        }

        if (empty($requests)) {
            $this->warn('No hay registros para procesar en el archivo consolidado.');

            return 0;
        }

        $processed = 0;
        $matchedByKey = 0;
        $updated = 0;
        $skippedWithoutMatch = 0;
        $skippedWithoutCounterparty = 0;
        $skippedWithoutCode = 0;
        $notFoundInDatabase = 0;

        foreach ($requests as $request) {
            $processed++;

            $sourceUserId = trim((string) data_get($request, 'user_id', ''));
            if ($sourceUserId === '' || ! isset($kredit[$sourceUserId]) || ! is_array($kredit[$sourceUserId])) {
                $skippedWithoutMatch++;

                continue;
            }

            $matchedByKey++;

            $counterparty = trim((string) data_get($request, 'counterparty', ''));
            if ($counterparty === '') {
                $skippedWithoutCounterparty++;

                continue;
            }

            $newUserId = trim((string) ($kredit[$sourceUserId][$counterparty] ?? ''));
            if ($newUserId === '') {
                $skippedWithoutMatch++;

                continue;
            }

            $code = trim((string) data_get($request, 'Code', data_get($request, 'code', '')));
            if ($code === '') {
                $skippedWithoutCode++;

                continue;
            }

            $rowsAffected = DB::transaction(function () use ($code, $newUserId): int {
                return DB::table('service_requests')
                    ->where('code', $code)
                    ->update([
                        'user_id' => $newUserId,
                    ]);
            });

            if ($rowsAffected > 0) {
                $updated++;
                $this->info('Actualizado: ' . $code . ' => ' . $newUserId);

                continue;
            }

            $notFoundInDatabase++;
            $this->line('No encontrado en base de datos: ' . $code);
        }

        $this->info('');
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->info('Total registros procesados: ' . $processed);
        $this->info('Registros que coinciden con la key de kredit: ' . $matchedByKey);
        $this->info('Registros actualizados: ' . $updated);
        $this->info('Registros sin coincidencia en kredit: ' . $skippedWithoutMatch);
        $this->info('Registros sin contraparte: ' . $skippedWithoutCounterparty);
        $this->info('Registros sin code: ' . $skippedWithoutCode);
        $this->info('Registros no encontrados en base de datos: ' . $notFoundInDatabase);
        $this->info('═══════════════════════════════════════════════════════════════');

        return 0;
    }
}