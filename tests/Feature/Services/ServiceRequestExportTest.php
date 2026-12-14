<?php

namespace Tests\Feature\Services;

use App\Exports\ServiceRequestExport;
use Tests\TestCase;

class ServiceRequestExportTest extends TestCase
{
    public function test_due_diligence_exports_have_aligned_columns(): void
    {
        $report = new ServiceRequestExport(collect());
        $headings = $report->headings();

        foreach (['Debida Diligencia', 'Debida Diligencia Intensificada'] as $type) {
            $request = (object) [
                'code' => 'OSR-1', 'type_service' => $type,
                'name_of_the_evaluated' => 'Evaluado', 'identification_number' => '123',
                'workstation' => 'Cargo', 'phone_1' => '1', 'phone_2' => '2',
                'address' => 'Dirección', 'city' => 'Ciudad', 'status' => 'Realizado',
                'is_pep' => 'No', 'result' => 'Favorable', 'contact_person_name' => 'Ana',
                'contact_person_position' => 'Gerente', 'contact_person_email' => 'ana@example.com',
                'created_at' => '2026-01-01',
            ];

            $mapped = $report->map($request);
            $this->assertCount(count($headings), $mapped);
            $this->assertSame($type, $mapped[array_search('Tipo de servicio', $headings, true)]);
            $this->assertSame('Favorable', $mapped[array_search('Resultado', $headings, true)]);
        }

        $this->assertNotContains('Tipo de prueba', $headings);
        $this->assertNotContains('Centro de costo', $headings);
    }
}
