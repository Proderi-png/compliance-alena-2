<?php

namespace App\Models\MettingDocument;

use Illuminate\Database\Eloquent\Model;
use App\Models\MettingDocument\MettingDocument;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MettingDocumentStatus extends Model
{
    use HasFactory;
    //use HasUuids;

    protected $guarded = [];
     protected $table = 'metting_document_statuses';

    /**
     * Obtener las actas de reunion con determinado estado
     * Relacion uno a muchos
     */
    // public function mettingDocuments()
    // {
    //     return $this->hasMany(MettingDocument::class);
    // }
}
