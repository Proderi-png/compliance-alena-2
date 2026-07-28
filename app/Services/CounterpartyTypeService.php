<?php

namespace App\Services;

use App\Models\CounterpartyType;

class CounterpartyTypeService
{
    /**
     * Catálogo fijo de documentos del sistema (clave => etiqueta en español).
     * No es editable por el admin: solo su estado (oculto/opcional/obligatorio)
     * varía por tipo de contraparte y tipo de persona.
     */
    public const DOCUMENT_FIELDS = [
        'identification_document_file' => 'Documento de identidad',
        'rut_file' => 'RUT',
        'chamber_commerce_file' => 'Archivo de cámara de comercio',
        'financial_state_file' => 'Archivo de estado financiero',
        'shareholding_composition_file' => 'Certificado de composición accionaria',
        'statement_income_file' => 'Archivo de declaración de renta(ultimo año)',
        'commercial_references_file' => 'Archivo de referencias comerciales',
        'bank_certification_file' => 'Archivo de certificación bancaria',
        'knowledge_format_file' => 'Archivo de formato de conocimiento',
        'other_file' => 'Otros Archivos',
        'credit_application_file' => 'Solicitud de Crédito',
        'payment_slip_file' => 'Volante de pago',
        'vixor_file' => 'Archivo Vixor',
    ];

    public const STATUS_LABELS = [
        'hidden' => 'Oculto',
        'optional' => 'Opcional',
        'required' => 'Obligatorio',
    ];

    /** @var array<string, CounterpartyType|null> caché estática por request, indexada por name */
    private static array $cache = [];

    // ---------- CRUD para los componentes admin ----------

    public static function getAll()
    {
        return CounterpartyType::orderBy('sort_order')->get();
    }

    public static function getType(string $id): CounterpartyType
    {
        return CounterpartyType::findOrFail($id);
    }

    public static function create(array $data): CounterpartyType
    {
        return CounterpartyType::create($data);
    }

    public static function update(string $id, array $data): CounterpartyType
    {
        $type = CounterpartyType::findOrFail($id);
        $type->update($data);

        return $type;
    }

    // ---------- Lecturas usadas por ServiceRequest y ClientsUsers ----------

    /**
     * name => label de los tipos activos, ordenados. Usado por el selector
     * de "Asignación de Contrapartes" en la gestión de usuarios de clientes.
     */
    public static function activeOptions(): array
    {
        return CounterpartyType::where('active', true)
            ->orderBy('sort_order')
            ->pluck('label', 'name')
            ->toArray();
    }

    /**
     * Igual que activeOptions() pero aplica el filtro Cliente/Cliente DDI
     * según el tipo de servicio, tal como lo hacía el selector de
     * "Contraparte" en la solicitud de servicio.
     */
    public static function serviceRequestCounterpartyOptions(?string $typeService): array
    {
        $options = self::activeOptions();

        if ($typeService === 'Debida Diligencia Intensificada') {
            unset($options['Cliente']);
        } else {
            unset($options['Cliente DDI']);
        }

        return $options;
    }

    /**
     * Reemplaza buildFileOptionsConfig() + getFileUploadOptions(): busca el
     * estado configurado (hidden|optional|required) para la contraparte/tipo
     * de persona/documento, y aplica encima las dos excepciones que dependen
     * de type_service (no son configurables por catálogo).
     *
     * @return array{required: bool, visible: bool}
     */
    public static function getFileUploadOptions(?string $counterparty, ?string $personType, string $fileName, ?string $typeService): array
    {
        $status = self::lookupStatus($counterparty, $personType, $fileName);

        $fileConfig = match ($status) {
            'required' => ['required' => true, 'visible' => true],
            'optional' => ['required' => false, 'visible' => true],
            default => ['required' => false, 'visible' => false],
        };

        // Para Cliente, el rut_file es obligatorio solo fuera de Debida Diligencia Intensificada
        if ($counterparty === 'Cliente' && $fileName === 'rut_file') {
            $fileConfig['required'] = $typeService !== 'Debida Diligencia Intensificada';
        }

        // vixor_file se muestra en TODAS las contrapartes solo cuando está seleccionado Debida Diligencia Intensificada
        if ($fileName === 'vixor_file') {
            $isDDI = $typeService === 'Debida Diligencia Intensificada';
            $fileConfig['visible'] = $isDDI;
            $fileConfig['required'] = false;
        }

        return $fileConfig;
    }

    private static function lookupStatus(?string $counterparty, ?string $personType, string $fileName): ?string
    {
        if (!$counterparty || !$personType) {
            return null;
        }

        $type = self::findActiveType($counterparty);

        return $type?->document_config[$personType][$fileName] ?? null;
    }

    private static function findActiveType(string $name): ?CounterpartyType
    {
        if (!array_key_exists($name, self::$cache)) {
            self::$cache[$name] = CounterpartyType::where('name', $name)->where('active', true)->first();
        }

        return self::$cache[$name];
    }
}
