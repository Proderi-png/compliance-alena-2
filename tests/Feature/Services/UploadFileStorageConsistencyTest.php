<?php

namespace Tests\Feature\Services;

use App\Services\ServiceRequests;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadFileStorageConsistencyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Reproduce el bug reportado: tras subir un documento de reemplazo,
     * la referencia que se guarda en `formats` debe apuntar exactamente
     * a donde el archivo quedó físicamente. Si no, Storage::exists()
     * (usado por el visor de documentos y por el hidratador de Filament
     * al reabrir el formulario) no encuentra el archivo recién subido.
     */
    public function test_uploaded_file_reference_is_resolvable_via_default_disk(): void
    {
        Storage::fake('local');
        $this->app['config']->set('filesystems.default', 'local');
        putenv('STORAGE=');

        $tempPath = 'due_diligences/rut_file-test123.pdf';
        Storage::disk('local')->put($tempPath, 'contenido de prueba');

        $link = ServiceRequests::uploadFile($tempPath, 'CONSULTORES/Empresa/2026/07/Juan/Formatos');

        $storedPath = is_array($link) ? reset($link) : $link;

        $this->assertTrue(
            Storage::exists($storedPath),
            "La ruta guardada '{$storedPath}' debe existir en el disco por defecto usado por Storage::exists()/download(), o el documento nunca se podrá volver a encontrar."
        );
    }
}
