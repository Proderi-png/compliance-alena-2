<?php

namespace App\Models\MettingDocument;

use App\Models\CompaniesModel;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocumentStatus;
use App\Models\MettingDocument\MettingDocumentEvidence;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class MettingDocument extends Model
{
    use HasFactory;
   // use HasUuids;
    /**
     * Habilitar la asignación masiva para poder guardar datos en la tabla del modelo.
     * Con $guarded se debn especificar los campos que queremos evitar que se llenen por asignación masiva.
     */
    protected $guarded = [];

    /**
     * Boot del modelo para eventos
     */
    protected static function boot()
    {
        parent::boot();

        // Cuando se elimine un acta, eliminar las relaciones con asistentes
        static::deleting(function ($mettingDocument) {
            $mettingDocument->assistants()->detach();

            // Eliminar las fotos de evidencia del disco y sus registros
            foreach ($mettingDocument->evidences as $evidence) {
                Storage::disk($evidence->disk ?: 's3')->delete($evidence->path);
            }
            $mettingDocument->evidences()->delete();
        });
    }

    /**
     * Obtener el cliente de una acta de reunion
     * Relacion uno a muchos (inversa)
     */
    public function company()
    {
        return $this->belongsTo(CompaniesModel::class);
    }


    /**
     * Obtener el usuario organizador (quien creó el acta)
     * Relacion uno a muchos (inversa)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener los asistentes de una acta de reunion
     * Relacion muchos a muchos
     */
    public function assistants()
    {
        return $this->belongsToMany(Assistant::class)->withPivot('type','approved', 'approval_date', 'ip_address', 'browser', 'device', 'comment', 'created_at', 'updated_at')->withTimestamps();
    }

    /**
     * Obtener el estado de una acta de reunion
     * Relacion uno a muchos (inversa)
     */
    public function status()
    {
        return $this->belongsTo(MettingDocumentStatus::class);
    }

    /**
     * Obtener las fotos de evidencia de una acta de reunion
     * Relacion uno a muchos
     */
    public function evidences()
    {
        return $this->hasMany(MettingDocumentEvidence::class);
    }
}
