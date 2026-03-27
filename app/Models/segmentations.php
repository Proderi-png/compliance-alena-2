<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class segmentations extends Model
{
    # Especificar la tabla asociada al modelo
    protected $table = 'segmentations';

    # Especificar los campos que se pueden asignar masivamente
    protected $fillable = [
        'user_id',
        'company_id',
        'counterparty',
        'type',
        'files',
    ];

    # Especificar que el campo 'files' es un array JSON
    protected $casts = [
        'files' => 'array',
    ];

    # Relación con el modelo User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    # Relación con el modelo CompaniesModel
    public function company()
    {
        return $this->belongsTo(CompaniesModel::class);
    }

}
