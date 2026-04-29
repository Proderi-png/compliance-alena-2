<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use App\Models\CompaniesModel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RestoreMettingDocumentActas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'metting:restore-document-actas';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restauración de documentos de reunión eliminados por error';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $path = storage_path('app/actas_consolidado.json');
        $omittedPath = storage_path('app/actas_omitidas_compania_no_encontrada.json');

        if (!file_exists($path)) {
            $this->error('Archivo de actas no encontrado: ' . $path);
            return 1;
        }

        $json = file_get_contents($path);
        $decoded = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('El archivo JSON es inválido: ' . json_last_error_msg());
            return 1;
        }

        $actas = $this->normalizeActas($decoded);
        if (empty($actas)) {
            $this->warn('No hay actas para procesar en el archivo.');
            return 0;
        }

        $restored = 0;
        $skippedExisting = 0;
        $omitted = [];

        foreach ($actas as $acta) {
            $code = (string) data_get($acta, 'codigo', 'SIN_CODIGO');
            $companyName = trim((string) data_get($acta, 'informacion_general.cliente', ''));

            if (MettingDocument::query()->where('code', $code)->exists()) {
                $skippedExisting++;
                $this->line('Acta existente omitida: ' . $code);
                continue;
            }

            if ($companyName === '') {
                $omitted[] = [
                    'codigo' => $code,
                    'motivo' => 'Acta sin cliente en informacion_general.cliente',
                    'acta' => $acta,
                ];
                continue;
            }

            $company = CompaniesModel::query()
                ->whereRaw('LOWER(name) = ?', [strtolower($companyName)])
                ->first();

            if (!$company) {
                $omitted[] = [
                    'codigo' => $code,
                    'cliente' => $companyName,
                    'motivo' => 'Empresa no encontrada en tabla companies',
                    'acta' => $acta,
                ];
                continue;
            }

            $participants = data_get($acta, 'participantes_firmas', []);
            $userId = $this->resolveUserId($participants);

            if (!$userId) {
                $omitted[] = [
                    'codigo' => $code,
                    'cliente' => $companyName,
                    'motivo' => 'No se pudo resolver user_id (no hay usuarios en la base de datos)',
                    'acta' => $acta,
                ];
                continue;
            }

            DB::transaction(function () use ($acta, $company, $userId, &$restored) {
                $code = (string) data_get($acta, 'codigo');
                $mettingDocument = MettingDocument::updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => (string) data_get($acta, 'nombre_acta', ''),
                        'date' => $this->parseDate(data_get($acta, 'informacion_general.fecha_reunion')),
                        'date_start' => $this->parseTime(data_get($acta, 'informacion_general.hora_inicio')),
                        'date_end' => $this->parseTime(data_get($acta, 'informacion_general.hora_finalizacion')),
                        'modality' => (string) data_get($acta, 'informacion_general.modalidad', ''),
                        'objective' => (string) data_get($acta, 'objetivo', ''),
                        'work_schedule' => (string) data_get($acta, 'agenda_cronograma_trabajo', ''),
                        'performed_activities' => (string) data_get($acta, 'actividades_realizadas', ''),
                        'conclusions_and_commitments' => (string) data_get($acta, 'conclusiones_compromisos', ''),
                        'company_id' => $company->id,
                        'user_id' => $userId,
                        'status_id' => 1,
                    ]
                );

                $participants = data_get($acta, 'participantes_firmas', []);
                foreach ($participants as $participant) {
                    $email = trim((string) data_get($participant, 'correo', ''));
                    if ($email === '') {
                        continue;
                    }

                    $assistant = Assistant::query()->where('email', $email)->first();

                    if ($assistant) {
                        $assistant->update([
                            'fullname' => (string) data_get($participant, 'nombre', ''),
                            'position' => (string) data_get($participant, 'cargo', ''),
                        ]);
                    } else {
                        $assistant = Assistant::create([
                            'fullname' => (string) data_get($participant, 'nombre', ''),
                            'position' => (string) data_get($participant, 'cargo', ''),
                            'email' => $email,
                        ]);
                    }

                    $pivotData = [
                        'type' => (string) data_get($participant, 'participante', 'Participante'),
                        'approved' => $this->mapApproved(data_get($participant, 'estado')),
                        'approval_date' => $this->parseDateTime(data_get($participant, 'fecha_firma')),
                        'ip_address' => data_get($participant, 'ip'),
                        'browser' => data_get($participant, 'navegador'),
                        'device' => data_get($participant, 'dispositivo'),
                        'comment' => data_get($participant, 'comentario'),
                    ];

                    $alreadyAttached = $mettingDocument->assistants()
                        ->where('assistant_id', $assistant->id)
                        ->exists();

                    if ($alreadyAttached) {
                        $mettingDocument->assistants()->updateExistingPivot($assistant->id, $pivotData);
                    } else {
                        $mettingDocument->assistants()->attach($assistant->id, $pivotData);
                    }
                }

                $this->updateMettingDocumentStatus($mettingDocument);
                $restored++;
            });

            $this->info('Acta restaurada: ' . $code);
        }

        file_put_contents(
            $omittedPath,
            json_encode($omitted, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        $this->info('Total actas procesadas: ' . count($actas));
        $this->info('Actas restauradas: ' . $restored);
        $this->info('Actas existentes omitidas: ' . $skippedExisting);
        $this->info('Actas omitidas: ' . count($omitted));
        $this->info('Archivo de actas omitidas: ' . $omittedPath);

        return 0;
    }

    private function normalizeActas(mixed $decoded): array
    {
        if (!is_array($decoded)) {
            return [];
        }

        // Si llega una sola acta como objeto JSON, envolverla en un arreglo.
        if (array_key_exists('codigo', $decoded)) {
            return [$decoded];
        }

        return $decoded;
    }

    private function resolveUserId(array $participants): ?string
    {
        $organizer = collect($participants)->first(function ($participant) {
            return strtolower((string) data_get($participant, 'participante')) === 'organizador';
        });

        $organizerEmail = trim((string) data_get($organizer, 'correo', ''));

        if ($organizerEmail !== '') {
            $userId = User::query()->where('email', $organizerEmail)->value('id');
            if ($userId) {
                return (string) $userId;
            }
        }

        $fallbackUserId = User::query()->value('id');
        return $fallbackUserId ? (string) $fallbackUserId : null;
    }

    private function parseDate(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('d/m/Y', trim($value))->format('Y-m-d');
        } catch (\Throwable $th) {
            return null;
        }
    }

    private function parseTime(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('H:i', trim($value))->format('H:i:s');
        } catch (\Throwable $th) {
            return null;
        }
    }

    private function parseDateTime(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('d/m/Y H:i', trim($value))->format('Y-m-d H:i:s');
        } catch (\Throwable $th) {
            return null;
        }
    }

    private function mapApproved(?string $estado): ?int
    {
        if (!$estado) {
            return null;
        }

        $normalized = strtoupper(trim($estado));

        if ($normalized === 'FIRMADO' || $normalized === 'APROBADO') {
            return 1;
        }

        if ($normalized === 'RECHAZADO') {
            return 0;
        }

        return null;
    }

    private function updateMettingDocumentStatus(MettingDocument $mettingDocument): void
    {
        $totalAssistants = $mettingDocument->assistants()->count();
        $signedCount = $mettingDocument->assistants()
            ->wherePivotNotNull('approved')
            ->count();

        if ($signedCount === 0) {
            $mettingDocument->status_id = 1;
        } elseif ($signedCount < $totalAssistants) {
            $mettingDocument->status_id = 2;
        } else {
            $mettingDocument->status_id = 3;
        }

        $mettingDocument->save();
    }
}
