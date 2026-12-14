<?php

namespace Tests\Feature\Services;

use App\Exports\Reports\generalReports;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class GeneralReportsExportTest extends TestCase
{
    public function test_due_diligence_exports_have_aligned_columns(): void
    {
        $report = new generalReports([]);
        $headings = $report->headings();

        foreach (['Debida Diligencia', 'Debida Diligencia Intensificada'] as $type) {
            $row = (object) [
                'operador_name' => 'Ana', 'operador_lastname' => 'Pérez',
                'company_services' => json_encode([$type => 100]), 'type_service' => $type,
                'num_fact_supplier' => null, 'company_type' => 'NIT', 'company_nit' => '123',
                'companies' => 'Empresa', 'client_name' => 'Juan', 'client_lastname' => 'López',
                'client_email' => 'juan@example.com', 'company_billing_time' => 30,
                'company_payment_days' => 15, 'date_end_service' => null, 'code' => 'OSR-1',
                'created_at' => '2026-01-01', 'name_of_the_evaluated' => 'Evaluado',
                'identification_number' => '456', 'workstation' => 'Cargo', 'phone_1' => '1',
                'phone_2' => '2', 'address' => 'Dirección', 'city' => 'Ciudad',
                'customer_comment' => '', 'operador_comment' => '', 'supplier_comment' => '',
                'operador_to_supplier_comment' => '', 'operador_to_customer_comment' => '',
                'formats' => null, 'result' => 'Favorable', 'supplier_result_document' => null,
                'status' => 'Realizado', 'status_accounting' => 'Facturado', 'num_fact' => 'F1',
                'date_modify_num_fact' => null, 'status_payment_supplier' => null,
                'num_siigo' => null, 'date_modify_num_siigo' => null,
            ];

            $mapped = $report->map($row);
            $this->assertCount(count($headings), $mapped);
            $this->assertSame($type, $mapped[array_search('TIPO DE SERVICIO', $headings, true)]);
            $this->assertSame('F1', $mapped[array_search('NUMERO DE FACTURA', $headings, true)]);
        }

        $sheet = (new Spreadsheet())->getActiveSheet();
        $report->styles($sheet);
        $this->assertSame('DATOS DEL EVALUADO', $sheet->getCell('K1')->getValue());
        $this->assertSame('DATOS DE FACTURACIÓN', $sheet->getCell('AC1')->getValue());
        $this->assertNotContains('FECHA DE POLIGRAFIA', $headings);
        $this->assertNotContains('FECHA DE VISITA', $headings);
    }
}
