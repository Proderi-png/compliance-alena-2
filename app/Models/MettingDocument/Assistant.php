<?php

namespace App\Models\MettingDocument;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Assistant extends Model
{
    use HasFactory;
   // use HasUuids;
    protected $guarded = [];

    /**
     * Obtener las actas de reunion en las que ha estado presente un asistente
     * Relacion muchos a muchos
     */
    public function mettingDocuments()
    {
        return $this->belongsToMany(MettingDocument::class)->withPivot('type','approved', 'ip_address', 'browser', 'device', 'comment', 'created_at', 'updated_at')->withTimestamps();
    }
}
