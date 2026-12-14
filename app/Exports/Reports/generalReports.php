<?php

namespace App\Exports\Reports;

use App\Services\ServiceRequests;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Calculation\TextData\Replace;

ini_set('memory_limit', '-1');

class generalReports implements FromCollection, WithCustomStartCell, WithHeadings, ShouldAutoSize,WithStyles,WithMapping
{
    public $filters;


    public function __construct($filters)
    {
        $this->filters = $filters;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return ServiceRequests::generalreports($this->filters);
    }

    public function startCell():string
    {
        return 'A2';
    }

    public function headings():array
    {
        return [
            //DATOS DEL SOLICITANTE
            "TIPO DE IDENTIFICACIÓN",
            "IDENTIFICACIÓN",
            "NOMBRE O RAZON SOCIAL",
            "USUARIO",
            "CORREO",
            "COSTO DEL SERVICIO",
            "DIA DE FACTURACIÓN",
            "DIA DE PAGO",

            //DATOS DEL OPERADOR
            "OPERADOR",
            "FECHA DE FINALIZADO EL SERVICIO",

            //DATOS DEL EVALUADO
            "CODE",
            "FECHA DE SOLICITUD",
            "TIPO DE SERVICIO",
            "EVALUADO",
            "IDENTIFICACIÓN",
            "CARGO",
            "TELEFONO",
            "DIRECCIÓN",
            "CIUDAD",
            "COMENTARIO DEL CLIENTE",
            "COMENTARIO DEL OPERADOR",
            "COMENTARIO DEL PROVEEDOR",
            "COMENTARIO DEL OPERADOR AL CLIENTE",
            "FORMATOS",
            "CONCEPTO O RESULTADO",
            "URL DEL INFORME",
            "URL DEL INFORME DEL PROVEEDOR",
            "ESTADO",

            //DATOS DE FACTURACION
            "ESTADO DE FACTURA",
            "NUMERO DE FACTURA",
            "FECHA DE MODIFICACIÓN",

            //DATOS DE CUENTAS POR PAGAR
            "ESTADO DE PAGO",
            "FACTURA O CUENTA DE COBRO",
            "CONSECUTIVO DE SIIGO",
            "FECHA DE MODIFICACIÓN",
        ];
    }

    public function styles(Worksheet $sheet)
    {
        foreach ([
            ['A', 'H', 'DATOS DEL SOLICITANTE', 'FABF8F'],
            ['I', 'J', 'DATOS DEL OPERADOR', 'D8E4BC'],
            ['K', 'AB', 'DATOS DEL EVALUADO', 'C5D9F1'],
            ['AC', 'AE', 'DATOS DE FACTURACIÓN', 'DDD9C4'],
            ['AF', 'AI', 'DATOS DE CUENTAS POR PAGAR', 'F2DCDB'],
        ] as [$first, $last, $label, $color]) {
            $sheet->mergeCells("{$first}1:{$last}1");
            $sheet->setCellValue("{$first}1", $label);
            $sheet->getStyle("{$first}1")->getAlignment()->setHorizontal('center');
            $sheet->getStyle("{$first}1")->getFont()->setBold(true);
            $sheet->getStyle("{$first}2:{$last}2")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => $color]],
            ]);
        }
        $sheet->getStyle('F')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
        $sheet->getStyle('A2:AI' . max(2, $sheet->getHighestRow()))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);
    }

    // ================================
    // map() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria
    // ================================
    public function map($row): Array
    {
        $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';
        $services = json_decode($row->company_services,true);
        $sevice_cost = $services[$row->type_service] ?? '';
        $factura = $row->num_fact_supplier ?? '';

        return [
            //datos de solicitante
            $row->company_type,
            $row->company_nit,
            $row->companies,
            $row->client_name ." ".$row->client_lastname,
            $row->client_email,
            $sevice_cost,
            $row->company_billing_time,
            $row->company_payment_days,

            //datos del operador
            $operador,
            $row->date_end_service,

            //datos del evaluado
            $row->code,
            $row->created_at,
            $row->type_service,
            $row->name_of_the_evaluated,
            $row->identification_number,
            $row->workstation,
            $row->phone_1 . " - ". $row->phone_2,
            $row->address,
            $row->city,
            $row->customer_comment,
            $row->operador_comment,
            $row->supplier_comment,
            $row->operador_to_customer_comment,
            $this->convertUrl($row->formats),
            $row->result,
            $this->reportsUrl($row->code),
            $this->supplierUrl($row->supplier_result_document),
            $row->status,

            //datos de facturacion
            $row->status_accounting,
            $row->num_fact,
            $row->date_modify_num_fact,

            //datos de cuentas por pagar
            $row->status_payment_supplier,
            $factura,
            $row->num_siigo,
            $row->date_modify_num_siigo,

        ];
    // ================================
    // FIN map() — LEGACY
    // ================================
    }

    private function convertUrl($formats)
    {
        if(!$formats){
            return '';
        }
        if (filter_var(str_replace('"',"" ,$formats), FILTER_VALIDATE_URL) !== false) {
            return $formats;
        }
        $format = json_decode($formats, true);
        foreach($format as $key => $value)
        {
            $format[$key] = route('ope.documents.formats',['base64' => base64_encode($value)]);
        }
        return json_encode($format);
    }

    private function reportsUrl($info)
    {
        if(!$info){
            return '';
        }
        return route('ope.service-request.read-documents',['base64' => base64_encode("code=".$info)]);
    }

    private function supplierUrl($info)
    {
        if(!$info){
            return '';
        }
        return route('ope.documents.supplier',['base64' => base64_encode($info)]);
    }
}
