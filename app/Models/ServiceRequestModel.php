<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ServiceRequestModel extends Model
{
    use HasFactory;
    use HasUuids;


    protected $table = 'service_requests';

    protected $fillable = [
        'user_operador_id',
        'user_id',
        'provider_visit_id',
        'provider_polygraphy_id',
        'code',
        'type_service',
        'name_of_the_evaluated',
        'identification_number',
        'type_document',
        'person_type',
        'counterparty',
        'workstation',
        'phone_1',
        'phone_2',
        'address',
        'city',
        'customer_comment',
        'operador_comment',
        'supplier_comment',
        'operador_to_supplier_comment',
        'operador_to_customer_comment',
        'formats',
        'members',
        'result',
        'result_document',
        'supplier_result_document',
        'supplier_status',
        'date_of_polygraphy',
        'date_of_polygraphy_finalized',
        'date_of_visit',
        'date_of_visit_finalized',
        'num_fact_supplier',
        'num_fact',
        'date_modify_num_fact',
        'num_siigo',
        'date_modify_num_siigo',
        'status_accounting',
        'status_payment_supplier',
        'status',
        'date_end_service',
        'contact_person_name',
        'contact_person_position',
        'contact_person_email',
        'num_consult',
        'is_pep',
        'intensified_at',
        'intensified_reason',
        'ddi_requested_docs',
        'ddi_docs_uploaded_at',
        'observacion',
        'ai_response',
        'ai_response_status',
        'created_at',
        'updated_at',
    ];

    const TYPE_SERVICE  = ['Debida Diligencia', 'Debida Diligencia Intensificada'];
    const RESULT        = ['Favorable','Desfavorable','Sin Definir', 'Para revisión'];
    const IS_PEP        = ['Sí', 'No'];
    const STATUS        = ['Pendiente','En proceso','Realizado','Intensificada','Cancelada','Rechazada'];
    const STATUS_ACCOUNTING = ['Facturado', 'Por facturar'];
    const PAYMENT_SUPPLIER = ['Pendiente por pagar', 'Contabilizado', 'Pagado'];

    protected $casts = [
        'formats' => 'array',
        'members' => 'array',
        'ai_response' => 'array',
        'intensified_at' => 'datetime',
        'ddi_docs_uploaded_at' => 'datetime',
    ];


    // Relación uno a muchos (invertido)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación uno a uno (invertida)
    public function userOperator()
    {
        return $this->belongsTo(User::class, 'user_operador_id');
    }

    /**
     * Indica si la solicitud tiene una respuesta de IA pendiente de revisión por el operador.
     */
    public function hasPendingAiResponse(): bool
    {
        return !empty($this->ai_response) && $this->ai_response_status === 'Pendiente';
    }

    /**
     * Mapea el concepto_final del agente IA al valor de result usado internamente.
     */
    public function aiResultConcept(): string
    {
        return match (strtoupper((string) data_get($this->ai_response, 'concepto_final'))) {
            'FAVORABLE'    => 'Favorable',
            'DESFAVORABLE' => 'Desfavorable',
            'REVISION'     => 'Para revisión',
            default        => 'Sin Definir',
        };
    }

    /**
     * Observaciones por defecto generadas a partir de la respuesta de IA
     * (resumen + conclusión); el operador puede editarlas al aprobar.
     */
    public function aiDefaultObservacion(): ?string
    {
        $response = $this->ai_response ?? [];

        return trim((string) data_get($response, 'resumen', '') . "\n\n" . (string) data_get($response, 'conclusion', '')) ?: null;
    }

    /**
     * Cierra la solicitud usando la respuesta aprobada del agente IA.
     * $data trae los campos diligenciados por el operador al aprobar
     * (is_pep, persona de contacto y observaciones editadas).
     * El correo de resultado se envía desde el componente.
     */
    public function approveAiResponse(array $data = []): void
    {
        $response = $this->ai_response ?? [];

        $archivos = collect(data_get($response, 'archivos', []))
            ->map(fn($archivo) => is_array($archivo) ? ($archivo['url'] ?? $archivo['link'] ?? null) : $archivo)
            ->filter()
            ->values();

        $resultDocument = $archivos->count() > 1
            ? $archivos->toJson(JSON_UNESCAPED_SLASHES)
            : $archivos->first();

        $this->update([
            'status'                  => 'Realizado',
            'result'                  => $this->aiResultConcept(),
            'is_pep'                  => $data['is_pep'] ?? null,
            'contact_person_name'     => $data['contact_person_name'] ?? null,
            'contact_person_position' => $data['contact_person_position'] ?? null,
            'contact_person_email'    => $data['contact_person_email'] ?? null,
            'observacion'             => $data['observacion'] ?? $this->aiDefaultObservacion(),
            'result_document'         => $resultDocument,
            'num_consult'             => data_get($response, 'no_vixor'),
            'status_accounting'       => 'Por facturar',
            'date_end_service'        => now(),
            'ai_response_status'      => 'Aprobada',
        ]);
    }

    /**
     * Marca la respuesta de IA como rechazada; la solicitud no se modifica.
     */
    public function rejectAiResponse(): void
    {
        $this->update(['ai_response_status' => 'Rechazada']);
    }
}
