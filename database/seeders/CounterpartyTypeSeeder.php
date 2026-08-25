<?php

namespace Database\Seeders;

use App\Models\CounterpartyType;
use App\Services\CounterpartyTypeService;
use Illuminate\Database\Seeder;

/**
 * Siembra los 14 tipos de contraparte que hoy están hardcodeados en
 * buildFileOptionsConfig() (app/Livewire/Module/ServiceRequest/CreateServiceRequestLivewire.php),
 * reproduciendo exactamente el mismo required/optional/hidden por documento
 * y tipo de persona, para no romper el comportamiento actual al migrar
 * al catálogo configurable.
 */
class CounterpartyTypeSeeder extends Seeder
{
    public function run(): void
    {
        $docKeys = array_keys(CounterpartyTypeService::DOCUMENT_FIELDS);

        $fill = function (array $overrides) use ($docKeys) {
            return array_replace(array_fill_keys($docKeys, 'hidden'), $overrides);
        };

        $allOptional = array_fill_keys($docKeys, 'optional');

        $standardNatural = $fill([
            'identification_document_file' => 'required',
            'rut_file' => 'required',
            'knowledge_format_file' => 'required',
            'other_file' => 'optional',
        ]);

        $standardJuridica = $fill([
            'identification_document_file' => 'required',
            'rut_file' => 'required',
            'chamber_commerce_file' => 'required',
            'shareholding_composition_file' => 'required',
            'statement_income_file' => 'optional',
            'knowledge_format_file' => 'required',
            'other_file' => 'optional',
        ]);

        $rows = [
            // sort_order, name, label, Natural, Juridica
            [1, 'Proveedor', 'Proveedor', $standardNatural, $standardJuridica],
            [2, 'Proveedor Financiero', 'Proveedor Financiero', $standardNatural, $standardJuridica],
            [3, 'Empleado', 'Empleado',
                $fill(['identification_document_file' => 'required', 'knowledge_format_file' => 'optional', 'other_file' => 'optional']),
                $fill(['identification_document_file' => 'required', 'knowledge_format_file' => 'optional', 'other_file' => 'optional']),
            ],
            [4, 'Accionista', 'Accionista', $allOptional, $allOptional],
            [5, 'Contratista', 'Contratista', $standardNatural, $standardJuridica],
            [6, 'beneficiario', 'Beneficiario', $allOptional, $allOptional],
            [7, 'Saneamiento', 'Saneamiento / Compra de Cartera',
                $fill(['other_file' => 'required']),
                $fill(['other_file' => 'required']),
            ],
            [8, 'prepago de obligacion', 'Prepago de Obligación',
                $fill(['other_file' => 'required']),
                $fill(['other_file' => 'required']),
            ],
            [9, 'Proveedor no Recurrente', 'Proveedor no Recurrente',
                $fill(['identification_document_file' => 'required', 'rut_file' => 'required', 'other_file' => 'optional']),
                $fill(['identification_document_file' => 'required', 'knowledge_format_file' => 'optional', 'other_file' => 'optional']),
            ],
            [10, 'Aliado Comercial', 'Aliado Comercial', $standardNatural, $standardJuridica],
            [11, 'Asesor Externo', 'Asesor Externo',
                $fill(['identification_document_file' => 'required', 'knowledge_format_file' => 'required', 'other_file' => 'optional']),
                $fill(['identification_document_file' => 'required', 'knowledge_format_file' => 'optional', 'other_file' => 'optional']),
            ],
            [12, 'Otros', 'Otros', $allOptional, $allOptional],
            [13, 'Cliente', 'Cliente',
                $fill(['identification_document_file' => 'required', 'rut_file' => 'required', 'knowledge_format_file' => 'required', 'vixor_file' => 'optional', 'other_file' => 'optional']),
                $fill(['identification_document_file' => 'required', 'rut_file' => 'required', 'chamber_commerce_file' => 'required', 'shareholding_composition_file' => 'required', 'statement_income_file' => 'optional', 'knowledge_format_file' => 'required', 'vixor_file' => 'optional', 'other_file' => 'optional']),
            ],
            [14, 'Cliente DDI', 'Cliente DDI',
                $fill(['identification_document_file' => 'required', 'knowledge_format_file' => 'required', 'credit_application_file' => 'required', 'payment_slip_file' => 'required', 'vixor_file' => 'required', 'other_file' => 'optional']),
                $fill(['identification_document_file' => 'required', 'knowledge_format_file' => 'optional', 'credit_application_file' => 'required', 'payment_slip_file' => 'required', 'vixor_file' => 'optional', 'other_file' => 'optional']),
            ],
        ];

        foreach ($rows as [$sortOrder, $name, $label, $natural, $juridica]) {
            CounterpartyType::firstOrCreate(
                ['name' => $name],
                [
                    'label' => $label,
                    'active' => true,
                    'sort_order' => $sortOrder,
                    'document_config' => ['Natural' => $natural, 'Juridica' => $juridica],
                ]
            );
        }
    }
}
