<?php

namespace Tests\Feature\ServiceRequest;

use App\Livewire\Module\ServiceRequest\EditServiceRequestLivewire;
use App\Models\ServiceRequestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EditServiceRequestCreateJsonTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function buildComponent(
        ServiceRequestModel $serviceRequest,
        string $evaluatedName = 'Juan Perez'
    ): EditServiceRequestLivewire {
        $component = new EditServiceRequestLivewire();
        $component->serviceRequest      = $serviceRequest;
        $component->name_of_the_evaluated = $evaluatedName;
        return $component;
    }

    private function makeServiceRequest(User $user, array $formats): ServiceRequestModel
    {
        return ServiceRequestModel::create([
            'user_id'               => $user->id,
            'code'                  => 'TEST-' . uniqid(),
            'type_service'          => 'Debida Diligencia',
            'name_of_the_evaluated' => 'Juan Perez',
            'identification_number' => '12345678',
            'city'                  => 'Bogota',
            'status'                => 'Rechazada',
            'formats'               => $formats,
        ]);
    }

    // -------------------------------------------------------------------------
    // Tests
    // -------------------------------------------------------------------------

    /**
     * Caso principal del bug: al editar con solo un documento nuevo,
     * los documentos anteriores que no se volvieron a subir deben conservarse.
     */
    public function test_existing_formats_are_fully_preserved_when_no_new_file_is_uploaded(): void
    {
        $user = User::factory()->create();

        $existingFormats = [
            'rut_file'                     => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/rut_file-old.pdf'],
            'identification_document_file' => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/id-old.pdf'],
            'knowledge_format_file'        => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/kf-old.pdf'],
        ];

        $serviceRequest = $this->makeServiceRequest($user, $existingFormats);
        $component      = $this->buildComponent($serviceRequest);
        // Ninguna propiedad de archivo fue cambiada (todas quedan como "")

        $result = $component->createjson();

        $this->assertSame(
            $existingFormats,
            $result,
            'Todos los formatos existentes deben devolverse sin cambios cuando no se sube ningún archivo nuevo.'
        );
    }

    /**
     * Solo el archivo recién subido debe reemplazar su clave.
     * Los demás archivos existentes deben conservarse intactos.
     */
    public function test_only_newly_uploaded_file_replaces_its_key_others_are_preserved(): void
    {
        // Usar disco local falso para Storage::exists() y Storage::move()
        Storage::fake('local');
        $this->app['config']->set('filesystems.default', 'local');
        putenv('STORAGE='); // StorageService lee env('STORAGE'); limpiarlo fuerza el backend local

        $user = User::factory()->create();

        $existingFormats = [
            'rut_file'                     => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/rut_file-old.pdf'],
            'identification_document_file' => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/id-old.pdf'],
            'knowledge_format_file'        => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/kf-old.pdf'],
        ];

        $serviceRequest = $this->makeServiceRequest($user, $existingFormats);

        // Simula el archivo temporal que Filament deposita en disco local tras getState()
        $newTempPath = 'due_diligences/rut_file-DOCnew123.pdf';
        Storage::disk('local')->put($newTempPath, 'contenido falso del archivo nuevo');

        $component           = $this->buildComponent($serviceRequest);
        $component->rut_file = $newTempPath; // solo este campo tiene un upload nuevo

        $result = $component->createjson();

        // rut_file debe haber sido procesado (valor distinto al original)
        $this->assertArrayHasKey('rut_file', $result);
        $this->assertNotSame(
            $existingFormats['rut_file'],
            $result['rut_file'],
            'rut_file debe haberse actualizado con el nuevo archivo.'
        );

        // identification_document_file debe conservarse exactamente igual
        $this->assertArrayHasKey('identification_document_file', $result);
        $this->assertSame(
            $existingFormats['identification_document_file'],
            $result['identification_document_file'],
            'identification_document_file no fue subido de nuevo; debe conservarse.'
        );

        // knowledge_format_file debe conservarse exactamente igual
        $this->assertArrayHasKey('knowledge_format_file', $result);
        $this->assertSame(
            $existingFormats['knowledge_format_file'],
            $result['knowledge_format_file'],
            'knowledge_format_file no fue subido de nuevo; debe conservarse.'
        );
    }

    /**
     * Si el valor de un campo es el mismo array que ya está en BD (Filament
     * lo rellena al hacer form->fill), no debe llamarse a savefile() para ese campo.
     * El valor debe quedar idéntico al original.
     */
    public function test_existing_array_value_in_property_is_not_re_saved(): void
    {
        $user = User::factory()->create();

        $existingFormats = [
            'rut_file' => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/rut_file-old.pdf'],
        ];

        $serviceRequest      = $this->makeServiceRequest($user, $existingFormats);
        $component           = $this->buildComponent($serviceRequest);

        // Simula que form->fill() pobló la propiedad con el array que ya estaba en BD
        $component->rut_file = $existingFormats['rut_file'];

        $result = $component->createjson();

        $this->assertSame(
            $existingFormats['rut_file'],
            $result['rut_file'],
            'Un array de ruta ya almacenada no debe tratarse como nuevo upload.'
        );
    }

    /**
     * Si formats en BD es null o vacío, createjson() debe devolver solo
     * los nuevos archivos subidos sin lanzar error.
     */
    public function test_createjson_handles_null_existing_formats_gracefully(): void
    {
        $user = User::factory()->create();

        $serviceRequest = $this->makeServiceRequest($user, []);
        $component      = $this->buildComponent($serviceRequest);
        // Sin nuevos uploads

        $result = $component->createjson();

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    /**
     * Reproduce el bug real reportado: Filament SIEMPRE hidrata el estado de un
     * FileUpload como un array indexado por UUID (ej. ['uuid-x' => 'ruta']),
     * incluso para campos de un solo archivo (ver BaseFileUpload::setUp()
     * -> afterStateHydrated en vendor/filament/forms). El código de producción
     * nunca recibe un string plano para un archivo recién subido, por lo que
     * el guard `is_string($file)` jamás detecta el nuevo archivo.
     */
    public function test_newly_uploaded_file_wrapped_in_keyed_array_replaces_its_key(): void
    {
        Storage::fake('local');
        $this->app['config']->set('filesystems.default', 'local');
        putenv('STORAGE=');

        $user = User::factory()->create();

        $existingFormats = [
            'rut_file'                     => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/rut_file-old.pdf'],
            'identification_document_file' => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/id-old.pdf'],
        ];

        $serviceRequest = $this->makeServiceRequest($user, $existingFormats);

        // Formato real que deja Filament tras form->fill()/getState(): array indexado por uuid
        $newTempPath = 'due_diligences/rut_file-DOCnew123.pdf';
        Storage::disk('local')->put($newTempPath, 'contenido falso del archivo nuevo');

        $component           = $this->buildComponent($serviceRequest);
        $component->rut_file = ['9e1f2a3b-uuid' => $newTempPath];

        $result = $component->createjson();

        $this->assertNotSame(
            $existingFormats['rut_file'],
            $result['rut_file'],
            'rut_file debe actualizarse aunque el nuevo valor venga envuelto en un array indexado por uuid.'
        );

        $this->assertSame(
            $existingFormats['identification_document_file'],
            $result['identification_document_file'],
            'identification_document_file no cambió; debe conservarse.'
        );
    }

    /**
     * Verifica que archivos de campos que no existían previamente en formats
     * (como credit_application_file) también se preservan si ya estaban guardados.
     */
    public function test_additional_file_fields_are_also_preserved(): void
    {
        $user = User::factory()->create();

        $existingFormats = [
            'knowledge_format_file'  => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/kf-old.pdf'],
            'credit_application_file' => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/credit-old.pdf'],
            'payment_slip_file'       => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/slip-old.pdf'],
            'vixor_file'              => [0 => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/vixor-old.pdf'],
        ];

        $serviceRequest = $this->makeServiceRequest($user, $existingFormats);
        $component      = $this->buildComponent($serviceRequest);

        $result = $component->createjson();

        foreach ($existingFormats as $key => $value) {
            $this->assertArrayHasKey($key, $result, "La clave '{$key}' debe conservarse.");
            $this->assertSame($value, $result[$key], "El valor de '{$key}' debe ser idéntico al existente.");
        }
    }
}
