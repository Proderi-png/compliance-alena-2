<?php

namespace Tests\Feature\ServiceRequest;

use App\Livewire\Module\ServiceRequest\EditServiceRequestLivewire;
use App\Models\ServiceRequestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EditServiceRequestFileHydrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_form_loads_both_due_diligence_service_types(): void
    {
        $user = User::factory()->create();

        foreach (ServiceRequestModel::TYPE_SERVICE as $type) {
            $request = ServiceRequestModel::create([
                'user_id' => $user->id,
                'code' => 'EDIT-' . uniqid(),
                'type_service' => $type,
                'name_of_the_evaluated' => 'Juan Perez',
                'identification_number' => '12345678',
                'status' => 'Rechazada',
                'counterparty' => 'Cliente',
                'person_type' => 'Natural',
            ]);

            Livewire::actingAs($user)
                ->test(EditServiceRequestLivewire::class, ['id' => $request->id])
                ->assertSet('type_service', $type);
        }
    }

    /**
     * En producción los documentos se guardan en S3 (STORAGE=s3), pero los
     * campos FileUpload del formulario de edición están fijados a
     * ->disk('local'). Al reabrir una solicitud rechazada, Filament
     * verifica si el documento ya guardado existe en disco 'local' antes de
     * mostrarlo; como el archivo solo existe en S3, la verificación falla y
     * el campo se vacía. Como el campo es obligatorio, esto bloquea el envío
     * completo del formulario (no solo el campo tocado), dando la impresión
     * de que el documento nuevo "no reemplaza" al anterior.
     */
    public function test_previously_uploaded_file_is_not_cleared_from_form_when_it_only_exists_remotely(): void
    {
        Storage::fake('local');
        $this->app['config']->set('filesystems.default', 'local');

        $user = User::factory()->create();

        $existingFormats = [
            'rut_file' => 'CONSULTORES/Empresa/2024/01/Juan/Formatos/rut_file-old.pdf',
        ];

        // El archivo NUNCA se crea en el disco 'local' fake: simula que solo
        // existe en S3 (STORAGE=s3), como ocurre en producción.

        $serviceRequest = ServiceRequestModel::create([
            'user_id'               => $user->id,
            'code'                  => 'TEST-' . uniqid(),
            'type_service'          => 'Debida Diligencia',
            'name_of_the_evaluated' => 'Juan Perez',
            'identification_number' => '12345678',
            'city'                  => 'Bogota',
            'status'                => 'Rechazada',
            'counterparty'          => 'Cliente',
            'person_type'           => 'Natural',
            'formats'               => $existingFormats,
        ]);

        $component = Livewire::actingAs($user)
            ->test(EditServiceRequestLivewire::class, ['id' => $serviceRequest->id]);

        $this->assertNotEmpty(
            $component->get('rut_file'),
            'El campo rut_file no debe vaciarse solo porque el archivo ya guardado no existe en el disco local: el documento vive en S3.'
        );
    }
}
