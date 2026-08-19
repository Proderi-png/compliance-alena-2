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
        'observacion',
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



}
