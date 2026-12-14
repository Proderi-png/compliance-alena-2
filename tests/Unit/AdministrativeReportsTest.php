<?php

namespace Tests\Unit;

use App\Exports\Reports\AdministrativeReports;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PHPUnit\Framework\TestCase;

class AdministrativeReportsTest extends TestCase
{
    public function test_due_diligence_columns_and_styles_remain_aligned(): void
    {
        $report = new AdministrativeReports([]);
        $headings = $report->headings();

        foreach (['Debida Diligencia', 'Debida Diligencia Intensificada'] as $type) {
            $row = (object) [
                'operador_name' => 'Ana', 'operador_lastname' => 'Pérez',
                'company_type' => 'NIT', 'company_nit' => '123', 'companies' => 'Empresa',
                'company_email' => 'empresa@example.com', 'client_name' => 'Juan',
                'client_lastname' => 'López', 'client_email' => 'juan@example.com',
                'date_end_service' => null, 'code' => 'OSR-1', 'created_at' => '2026-01-01',
                'type_service' => $type, 'name_of_the_evaluated' => 'Evaluado',
                'identification_number' => '456', 'workstation' => 'Cargo', 'phone_1' => '1',
                'phone_2' => '2', 'address' => 'Dirección', 'city' => 'Ciudad',
                'num_fact_supplier' => 'F1', 'num_siigo' => 'S1',
                'status_payment_supplier' => 'Pagado', 'date_modify_num_siigo' => null,
            ];

            $mapped = $report->map($row);
            $this->assertCount(count($headings), $mapped);
            $this->assertSame($type, $mapped[array_search('TIPO DE SERVICIO', $headings, true)]);
            $this->assertSame('F1', $mapped[array_search('NUMERO DE FACTURA O CUENTA DE COBRO', $headings, true)]);
        }

        $sheet = (new Spreadsheet())->getActiveSheet();
        $report->styles($sheet);
        $this->assertSame('DATOS DEL EVALUADO', $sheet->getCell('I1')->getValue());
        $this->assertSame('DATOS DE FACTURACIÓN', $sheet->getCell('R1')->getValue());
        $this->assertNotContains('FECHA DE POLIGRAFIA', $headings);
        $this->assertNotContains('FECHA DE VISITA', $headings);
    }
}
