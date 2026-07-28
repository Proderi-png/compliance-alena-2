<?php

namespace App\Models\MettingDocument;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class MettingDocumentEvidence extends Model
{
    use HasFactory;

    // "evidence" es invariante en plural en ingles, Eloquent no lo detecta solo
    protected $table = 'metting_document_evidences';

    protected $guarded = [];

    /**
     * Obtener el acta de reunion a la que pertenece esta evidencia
     * Relacion uno a muchos (inversa)
     */
    public function mettingDocument()
    {
        return $this->belongsTo(MettingDocument::class);
    }

    /**
     * Obtener el usuario que subio la evidencia
     * Relacion uno a muchos (inversa)
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getUrlAttribute(): ?string
    {
        return Storage::disk($this->disk ?: 's3')->url($this->path);
    }

    /**
     * Imagen codificada en base64 para incrustar en el PDF (DomPDF no tiene
     * habilitado el acceso a imagenes remotas, ver config/dompdf.php enable_remote)
     */
    public function getBase64Attribute(): ?string
    {
        try {
            $disk = Storage::disk($this->disk ?: 's3');
            $mime = $disk->mimeType($this->path) ?: 'image/jpeg';

            return 'data:' . $mime . ';base64,' . base64_encode($disk->get($this->path));
        } catch (\Throwable $e) {
            return null;
        }
    }
}
