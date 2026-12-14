<?php

namespace Tests\Unit;

use App\Exports\Reports\AccountantReports;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PHPUnit\Framework\TestCase;

class AccountantReportsTest extends TestCase
{
    public function test_due_diligence_columns_and_styles_remain_aligned(): void
    {
        $report = new AccountantReports([]);
        $headings = $report->headings();

        foreach (['Debida Diligencia', 'Debida Diligencia Intensificada'] as $type) {
            $row = (object) [
                'company_type' => 'NIT', 'company_nit' => '123', 'companies' => 'Empresa',
                'company_email' => 'empresa@example.com', 'client_name' => 'Ana',
                'client_lastname' => 'Pérez', 'client_email' => 'ana@example.com',
                'company_services' => json_encode([$type => 100]),
                'company_billing_time' => 30, 'company_payment_days' => 15,
                'operador_name' => 'Juan', 'operador_lastname' => 'López',
                'date_end_service' => '2026-01-02', 'code' => 'OSR-1',
                'created_at' => '2026-01-01', 'type_service' => $type,
                'name_of_the_evaluated' => 'Evaluado', 'identification_number' => '456',
                'workstation' => 'Cargo', 'phone_1' => '1', 'phone_2' => '2',
                'address' => 'Dirección', 'city' => 'Ciudad', 'num_fact' => 'F1',
                'status_accounting' => 'Facturado', 'date_modify_num_fact' => '2026-01-03',
            ];

            $mapped = $report->map($row);
            $this->assertCount(count($headings), $mapped);
            $this->assertSame($type, $mapped[array_search('TIPO DE SERVICIO', $headings, true)]);
            $this->assertSame('F1', $mapped[array_search('NUMERO DE FACTURA', $headings, true)]);
        }

        $sheet = (new Spreadsheet())->getActiveSheet();
        $report->styles($sheet);
        $this->assertSame('DATOS DEL EVALUADO', $sheet->getCell('L1')->getValue());
        $this->assertSame('DATOS DEL FACTURACION', $sheet->getCell('U1')->getValue());
        $this->assertNotContains('FECHA DE POLIGRAFIA', $headings);
        $this->assertNotContains('FECHA DE VISITA', $headings);
    }
}
