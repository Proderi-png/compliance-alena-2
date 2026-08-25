<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncServiceRequestCounterparties extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'service-request:sync-counterparties';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Completa counterparty y num_consult en services_request_consolidado.json';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $path = storage_path('app/services_request_consolidado.json');

        if (! file_exists($path)) {
            $this->error('Archivo no encontrado: ' . $path);

            return 1;
        }

        $json = file_get_contents($path);
        $requests = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('El archivo JSON es inválido: ' . json_last_error_msg());

            return 1;
        }

        if (! is_array($requests) || empty($requests)) {
            $this->warn('No hay registros para procesar en el archivo.');

            return 0;
        }

        $totalWithoutCounterparty = 0;
        $updated = 0;
        $notFound = 0;

        foreach ($requests as $index => $request) {
            $currentCounterparty = trim((string) data_get($request, 'counterparty', ''));

            if ($currentCounterparty !== '') {
                continue;
            }

            $totalWithoutCounterparty++;

            $record = $this->resolveCounterparty($request);

            if (! $record) {
                $notFound++;
                $this->line('Sin resultado: ' . (string) data_get($request, 'num_consult', data_get($request, 'identification_number', 'SIN_REFERENCIA')));

                continue;
            }

            $resolvedCounterparty = trim((string) data_get($record, 'counterparty', ''));

            if ($resolvedCounterparty === '') {
                $notFound++;
                $this->line('Resultado sin contraparte: ' . (string) data_get($request, 'num_consult', data_get($request, 'identification_number', 'SIN_REFERENCIA')));

                continue;
            }

            $requests[$index]['counterparty'] = $resolvedCounterparty;

            $resolvedNumConsult = $this->formatNumConsult(data_get($record, 'consulta_id'));
            if ($resolvedNumConsult !== null) {
                $requests[$index]['num_consult'] = $resolvedNumConsult;
            }

            $updated++;
            $this->info(
                'Actualizado: ' . (string) data_get($request, 'identification_number', 'SIN_IDENTIFICACION')
                . ' => ' . $resolvedCounterparty
                . ($resolvedNumConsult ? ' / ' . $resolvedNumConsult : '')
            );
        }

        file_put_contents(
            $path,
            json_encode($requests, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        $this->info('');
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->info('Total registros: ' . count($requests));
        $this->info('Registros sin contraparte: ' . $totalWithoutCounterparty);
        $this->info('Registros actualizados: ' . $updated);
        $this->info('Registros sin resultado: ' . $notFound);
        $this->info('Archivo actualizado: ' . $path);
        $this->info('═══════════════════════════════════════════════════════════════');

        return 0;
    }

    private function resolveCounterparty(array $request): ?array
    {
        $numConsult = trim((string) data_get($request, 'num_consult', ''));
        $identificationNumber = trim((string) data_get($request, 'identification_number', ''));

        if ($numConsult !== '') {
            $record = $this->fetchComplianceRecord($this->numConsultUrl($numConsult));

            if ($record) {
                return $record;
            }
        }

        if ($identificationNumber !== '') {
            return $this->fetchComplianceRecord($this->identificationNumberUrl($identificationNumber));
        }

        return null;
    }

    private function fetchComplianceRecord(string $url): ?array
    {
        try {
            $response = Http::acceptJson()
                ->timeout(20)
                ->retry(2, 250)
                ->get($url);
        } catch (\Throwable $th) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $payload = $response->json();

        if (empty($payload)) {
            return null;
        }

        if (isset($payload[0]) && is_array($payload[0])) {
            return $payload[0];
        }

        return is_array($payload) ? $payload : null;
    }

    private function numConsultUrl(string $numConsult): string
    {
        return 'http://46.202.93.148/api/v2/compliance/' . rawurlencode($numConsult);
    }

    private function identificationNumberUrl(string $identificationNumber): string
    {
        return 'http://46.202.93.148/api/v2/compliance-number/' . rawurlencode($identificationNumber);
    }

    private function formatNumConsult(mixed $consultaId): ?string
    {
        $consultaId = trim((string) $consultaId);

        if ($consultaId === '') {
            return null;
        }

        if (str_starts_with($consultaId, 'C')) {
            return $consultaId;
        }

        return 'C' . $consultaId;
    }
}