<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceRequestModel as ServiceRequest;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ServiceRequestSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('data/ServiceRequest.json');

        if (!File::exists($jsonPath)) {
            $this->command->error("Archivo no encontrado en: $jsonPath");
            return;
        }

        $json = File::get($jsonPath);
        $data = json_decode($json, true);

        foreach ($data as $item) {
            // --- VALIDACIÓN DE ENUMS ---

            // 1. Validar Status
            $allowedStatus = ['Pendiente', 'En proceso', 'Realizado', 'Cancelada', 'Intensificada', 'Cancelada por el cliente'];
            $statusValue = in_array($item['status'], $allowedStatus) ? $item['status'] : 'Pendiente';

            // 2. Validar Result (IMPORTANTE: Debe coincidir con tildes)
            $allowedResult = ['Favorable', 'Desfavorable', 'Sin Definir', 'Favorable con observación'];
            $resultValue = in_array($item['result'], $allowedResult) ? $item['result'] : 'Sin Definir';

            // 3. Validar is_pep (IMPORTANTE: Debe coincidir con la tilde en 'Sí')
            $allowedPep = ['Sí', 'No'];
            $isPepValue = in_array($item['is_pep'], $allowedPep) ? $item['is_pep'] : 'No';

            ServiceRequest::create([
                // Identificación y Relaciones
                'id'                            =>  (string) Str::uuid(),
                'user_operador_id'              => $this->nullIfEmpty($item['user_operador_id']),
                'user_id'                       => $this->nullIfEmpty($item['user_id']),
                'provider_visit_id'             => $this->nullIfEmpty($item['provider_visit_id']),
                'provider_polygraphy_id'        => $this->nullIfEmpty($item['provider_polygraphy_id']),

                // Información General
                'Code'                          => $item['Code'] ?? null,
                'type_service'                  => $item['type_service'] ?? null,
                'status'                        => $statusValue,

                // Datos del Evaluado
                'name_of_the_evaluated'         => $item['name_of_the_evaluated'] ?? null,
                'identification_number'         => $item['identification_number'] ?? null,
                'type_document'                 => $item['type_document'] ?? null,
                'person_type'                   => $item['person_type'] ?? null,
                'counterparty'                  => $item['counterparty'] ?? null,
                'workstation'                   => $item['workstation'] ?? null,

                // Ubicación y Contacto
                'phone_1'                       => $item['phone_1'] ?? null,
                'phone_2'                       => $item['phone_2'] ?? null,
                'address'                       => $item['address'] ?? null,
                'city'                          => $item['city'] ?? null,
                'contact_person_name'           => $item['contact_person_name'] ?? null,
                'contact_person_position'       => $item['contact_person_position'] ?? null,
                'contact_person_email'          => $item['contact_person_email'] ?? null,

                // Comentarios
                'customer_comment'              => $item['customer_comment'] ?? null,
                'operador_comment'              => $item['operador_comment'] ?? null,
                'supplier_comment'              => $item['supplier_comment'] ?? null,
                'operador_to_supplier_comment'  => $item['operador_to_supplier_comment'] ?? null,
                'operador_to_customer_comment'  => $item['operador_to_customer_comment'] ?? null,

                // Resultados y Enums validados
                // --- CAMBIO SOLICITADO: Enviar {} si está vacío ---
                'formats'                       => $this->jsonOrEmpty($item['formats'] ?? null),
                'members'                       => $this->jsonOrEmpty($item['members'] ?? null),
                'result'                        => $resultValue, // Validado
                'is_pep'                        => $isPepValue,  // Validado
                'concept_document'              => $item['concept_document'] ?? null,
                'supplier_result_document'      => $item['supplier_result_document'] ?? null,
                'supplier_status'               => $item['supplier_status'] ?? null,
                'num_consult'                   => $item['num_consult'] ?? null,

                // Facturación y Contabilidad
                'num_fact_supplier'             => $item['num_fact_supplier'] ?? null,
                'num_fact'                      => $item['num_fact'] ?? null,
                'num_siigo'                     => $item['num_siigo'] ?? null,
                'status_accounting'             => $item['status_accounting'] ?? null,
                'status_payment_supplier'       => $item['status_payment_supplier'] ?? null,

                // Fechas
                'date_of_polygraphy'            => $this->formatDate($item['date_of_polygraphy']),
                'date_of_polygraphy_finalized'  => $this->formatDate($item['date_of_polygraphy_finalized']),
                'date_of_visit'                 => $this->formatDate($item['date_of_visit']),
                'date_of_visit_finalized'       => $this->formatDate($item['date_of_visit_finalized']),
                'date_modify_num_fact'          => $this->formatDate($item['date_modify_num_fact']),
                'date_modify_num_siigo'         => $this->formatDate($item['date_modify_num_siigo']),
                'date_end_service'              => $this->formatDate($item['date_end_service']),

                'created_at'                    => $this->formatDate($item['created_at']) ?? now(),
                'updated_at'                    => $this->formatDate($item['updated_at']) ?? now(),
            ]);
        }
    }

    private function nullIfEmpty($value) {
        return ($value === "" || $value === null) ? null : $value;
    }

    /**
     * Retorna un array vacío (que se guarda como {}) si el valor es ""
     */
    private function jsonOrEmpty($value)
{
    if ($value === "" || $value === null) {
        // Al castear a (object), Laravel lo enviará como {} a la base de datos
        return (object) [];
    }
    return $value;
}

    private function formatDate($value) {
        if (empty($value) || !preg_match('/[0-9]/', $value)) return null;
        try {
            if (str_contains($value, '/')) {
                return Carbon::createFromFormat('d/m/Y H:i', $value)->format('Y-m-d H:i:s');
            }
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }
}
