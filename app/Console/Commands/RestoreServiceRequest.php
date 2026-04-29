<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ServiceRequestModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RestoreServiceRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'service-request:restore {--update : Actualizar registros existentes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restauración de solicitudes de servicios desde archivo JSON consolidado';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $path = storage_path('app/services_request_consolidado.json');
        $omittedPath = storage_path('app/service_request_omitted_invalid_users.json');

        if (!file_exists($path)) {
            $this->error('Archivo de servicios no encontrado: ' . $path);
            return 1;
        }

        $json = file_get_contents($path);
        $decoded = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('El archivo JSON es inválido: ' . json_last_error_msg());
            return 1;
        }

        $requests = is_array($decoded) ? $decoded : [];
        if (empty($requests)) {
            $this->warn('No hay solicitudes para procesar en el archivo.');
            return 0;
        }

        $restored = 0;
        $skippedExisting = 0;
        $omitted = [];

        foreach ($requests as $index => $request) {
            $code = (string) data_get($request, 'Code', 'SIN_CODIGO');
            $userOperadorId = (string) data_get($request, 'user_operador_id', '');
            $userId = (string) data_get($request, 'user_id', '');

            // Validar que los users existan
            $userOperador = User::find($userOperadorId);
            $user = User::find($userId);

            if (!$userOperador || !$user) {
                $omitted[] = [
                    'code' => $code,
                    'user_operador_id' => $userOperadorId,
                    'user_id' => $userId,
                    'user_operador_exists' => $userOperador ? true : false,
                    'user_exists' => $user ? true : false,
                    'motivo' => 'Usuario operador o usuario no encontrado en tabla users',
                    'request' => $request,
                ];
                $this->warn("Solicitud omitida: {$code} - Usuarios no válidos");
                continue;
            }

            // Verificar si existe
            $existing = ServiceRequestModel::query()->where('code', $code)->first();
            if ($existing && !$this->option('update')) {
                $skippedExisting++;
                $this->line('Solicitud existente omitida: ' . $code);
                continue;
            }

            // Crear o actualizar la solicitud
            DB::transaction(function () use ($request, &$restored, $code, $existing) {
                $data = [
                    'user_operador_id' => data_get($request, 'user_operador_id'),
                    'user_id' => data_get($request, 'user_id'),
                    'provider_visit_id' => $this->nullIfEmpty(data_get($request, 'provider_visit_id')),
                    'provider_polygraphy_id' => $this->nullIfEmpty(data_get($request, 'provider_polygraphy_id')),
                    'code' => $code,
                    'type_service' => (string) data_get($request, 'type_service', 'Debida Diligencia'),
                    'name_of_the_evaluated' => data_get($request, 'name_of_the_evaluated'),
                    'identification_number' => data_get($request, 'identification_number'),
                    'type_document' => data_get($request, 'type_document'),
                    'person_type' => data_get($request, 'person_type'),
                    'counterparty' => data_get($request, 'counterparty', ''),
                    'workstation' => data_get($request, 'workstation', ''),
                    'phone_1' => data_get($request, 'phone_1', ''),
                    'phone_2' => data_get($request, 'phone_2', ''),
                    'address' => data_get($request, 'address', ''),
                    'city' => data_get($request, 'city', ''),
                    'customer_comment' => data_get($request, 'customer_comment', ''),
                    'operador_comment' => data_get($request, 'operador_comment', ''),
                    'supplier_comment' => data_get($request, 'supplier_comment', ''),
                    'operador_to_supplier_comment' => data_get($request, 'operador_to_supplier_comment', ''),
                    'operador_to_customer_comment' => data_get($request, 'operador_to_customer_comment', ''),
                    'formats' => json_encode(
                        is_string(data_get($request, 'formats'))
                            ? json_decode(data_get($request, 'formats'), true)
                            : data_get($request, 'formats', [])
                    ),
                    'members' => json_encode(
                        is_string(data_get($request, 'members'))
                            ? json_decode(data_get($request, 'members'), true)
                            : data_get($request, 'members', [])
                    ),
                    'result' => data_get($request, 'result', 'Sin Definir'),
                    'is_pep' => $this->normalizeIsPep(data_get($request, 'is_pep', 'No')),
                    'concept_document' => data_get($request, 'concept_document', ''),
                    'supplier_result_document' => data_get($request, 'supplier_result_document', ''),
                    'supplier_status' => data_get($request, 'supplier_status', ''),
                    'date_of_polygraphy' => $this->parseDate(data_get($request, 'date_of_polygraphy')),
                    'date_of_polygraphy_finalized' => $this->parseDate(data_get($request, 'date_of_polygraphy_finalized')),
                    'date_of_visit' => $this->parseDate(data_get($request, 'date_of_visit')),
                    'date_of_visit_finalized' => $this->parseDate(data_get($request, 'date_of_visit_finalized')),
                    'num_fact_supplier' => data_get($request, 'num_fact_supplier', ''),
                    'num_fact' => data_get($request, 'num_fact', ''),
                    'date_modify_num_fact' => $this->parseDate(data_get($request, 'date_modify_num_fact')),
                    'num_siigo' => data_get($request, 'num_siigo', ''),
                    'date_modify_num_siigo' => $this->parseDate(data_get($request, 'date_modify_num_siigo')),
                    'status_accounting' => data_get($request, 'status_accounting', ''),
                    'status_payment_supplier' => data_get($request, 'status_payment_supplier', ''),
                    'status' => data_get($request, 'status', 'Pendiente'),
                    'date_end_service' => $this->parseDateTime(data_get($request, 'date_end_service')),
                    'contact_person_name' => data_get($request, 'contact_person_name', ''),
                    'contact_person_position' => data_get($request, 'contact_person_position', ''),
                    'contact_person_email' => data_get($request, 'contact_person_email', ''),
                    'num_consult' => data_get($request, 'num_consult', ''),
                ];

                if ($existing) {
                    // Actualizar registros existentes - mantener created_at original
                    $updateData = array_merge(
                        array_diff_key($data, ['created_at' => null]),
                        [
                            'updated_at' => $this->parseDateTime(data_get($request, 'updated_at')) ?? $this->parseDateTime(data_get($request, 'created_at')),
                        ]
                    );
                    DB::table('service_requests')
                        ->where('id', $existing->id)
                        ->update($updateData);
                    $this->info('Solicitud actualizada: ' . $code);
                } else {
                    // Crear nuevas solicitudes con timestamps del JSON
                    $insertData = array_merge($data, [
                        'id' => (string) \Illuminate\Support\Str::orderedUuid(),
                        'created_at' => $this->parseDateTime(data_get($request, 'created_at')),
                        'updated_at' => $this->parseDateTime(data_get($request, 'updated_at')) ?? $this->parseDateTime(data_get($request, 'created_at')),
                    ]);
                    DB::table('service_requests')->insert($insertData);
                    $this->info('Solicitud restaurada: ' . $code);
                }

                $restored++;
            });
        }

        // Guardar omitidas en archivo JSON
        file_put_contents(
            $omittedPath,
            json_encode($omitted, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        $this->info('');
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->info('Total solicitudes procesadas: ' . count($requests));
        $this->info('Solicitudes restauradas: ' . $restored);
        $this->info('Solicitudes existentes omitidas: ' . $skippedExisting);
        $this->info('Solicitudes omitidas (usuarios no válidos): ' . count($omitted));
        if (count($omitted) > 0) {
            $this->info('Archivo de solicitudes omitidas: ' . $omittedPath);
        }
        $this->info('═══════════════════════════════════════════════════════════════');

        return 0;
    }

    private function parseDate(?string $value): ?string
    {
        if (!$value || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        // Intentar diferentes formatos de fecha
        $formats = [
            'd de F de Y',  // "07 de enero de 2026"
            'd/m/Y',        // "07/01/2026"
            'Y-m-d',        // "2026-01-07"
            'd-m-Y',        // "07-01-2026"
        ];

        foreach ($formats as $format) {
            try {
                return \Carbon\Carbon::createFromFormat($format, $value)->format('Y-m-d');
            } catch (\Throwable $th) {
                continue;
            }
        }

        return null;
    }

    private function nullIfEmpty(?string $value): ?string
    {
        if (!$value || trim($value) === '') {
            return null;
        }

        return trim($value);
    }

    private function normalizeIsPep(?string $value): string
    {
        $value = trim((string) $value);
        
        // Valores válidos según el modelo
        $validValues = ['Sí', 'No'];
        
        if (in_array($value, $validValues)) {
            return $value;
        }

        // Si el valor no es válido, devolver "No" por defecto
        return 'No';
    }

    private function parseDateTime(?string $value): ?string
    {
        if (!$value || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        // Intentar diferentes formatos de datetime
        $formats = [
            'Y-m-d H:i:s',     // "2026-04-28 14:56:41"
            'd/m/Y H:i:s',      // "07/01/2026 14:56:41"
            'd/m/Y',            // "07/01/2026"
            'Y-m-d',            // "2026-01-07"
            'd-m-Y',            // "07-01-2026"
        ];

        foreach ($formats as $format) {
            try {
                $date = \Carbon\Carbon::createFromFormat($format, $value);
                return $date->format('Y-m-d H:i:s');
            } catch (\Throwable $th) {
                continue;
            }
        }

        // Intentar parsear formato español "DD de MESES de YYYY"
        // Ejemplo: "07 de enero de 2026"
        if (preg_match('/^(\d{1,2})\s+de\s+(\w+)\s+de\s+(\d{4})$/', $value, $matches)) {
            $day = $matches[1];
            $monthName = $matches[2];
            $year = $matches[3];

            $monthMap = [
                'enero' => 1, 'febrero' => 2, 'marzo' => 3, 'abril' => 4,
                'mayo' => 5, 'junio' => 6, 'julio' => 7, 'agosto' => 8,
                'septiembre' => 9, 'octubre' => 10, 'noviembre' => 11, 'diciembre' => 12,
                'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4,
                'may' => 5, 'jun' => 6, 'jul' => 7, 'aug' => 8,
                'sep' => 9, 'oct' => 10, 'nov' => 11, 'dec' => 12,
            ];

            $month = $monthMap[strtolower($monthName)] ?? null;
            if ($month) {
                try {
                    $date = \Carbon\Carbon::createFromDate($year, $month, $day);
                    return $date->format('Y-m-d H:i:s');
                } catch (\Throwable $th) {
                    return null;
                }
            }
        }

        return null;
    }
}
