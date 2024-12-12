<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\PolygraphRequestModel;
use App\Models\VettingRequestModel;
use App\Models\ProviderModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Testing\Fluent\Concerns\Has;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ServiceRequestModel extends Model
{
    use HasFactory;
    use HasUuids;


    protected $table = 'service_requests';
    protected $guarded = [];

    const TYPE_SERVICE  = ['Debida Diligencia'];
    const RESULT        = ['Favorable','Desfavorable','Sin Definir', 'Para revisión'];
    const STATUS        = ['Pendiente','En proceso','Realizado','Intensificada'];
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
