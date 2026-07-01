<?php

namespace Tests\Feature\Services;

use App\Models\ServiceRequestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuditServiceRequestFormatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_missing_files_and_leaves_matching_ones_out(): void
    {
        Storage::fake('s3');

        $user = User::factory()->create();

        Storage::disk('s3')->put('CONSULTORES/X/id-ok.pdf', 'contenido');

        ServiceRequestModel::create([
            'user_id'               => $user->id,
            'code'                  => 'AUDIT-OK',
            'type_service'          => 'Debida Diligencia',
            'name_of_the_evaluated' => 'Prueba OK',
            'identification_number' => '1',
            'city'                  => 'Bogota',
            'status'                => 'Rechazada',
            'formats'               => ['identification_document_file' => [0 => 'CONSULTORES/X/id-ok.pdf']],
        ]);

        ServiceRequestModel::create([
            'user_id'               => $user->id,
            'code'                  => 'AUDIT-MISSING',
            'type_service'          => 'Debida Diligencia',
            'name_of_the_evaluated' => 'Prueba Missing',
            'identification_number' => '2',
            'city'                  => 'Bogota',
            'status'                => 'Rechazada',
            'formats'               => ['rut_file' => [0 => 'CONSULTORES/X/rut-missing.pdf']],
        ]);

        $this->artisan('service-request:audit-formats', ['--disk' => 's3'])
            ->expectsOutputToContain('Rutas verificadas: 2')
            ->expectsOutputToContain('Rutas no encontradas en disco: 1')
            ->assertExitCode(0);
    }
}
