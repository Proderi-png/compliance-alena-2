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

            //DATOS DEL POLIGRAFISTA
            "TIPO DE IDENTIFICACIÓN",
            "IDENTIFICACIÓN",
            "NOMBRE O RAZON SOCIAL",
            "COSTO DEL SERVICIO",
            "FECHA DE FINALIZADO EL SERVICIO",
            'DIA DE FACTURACIÓN',
            'DIA DE PAGO',

            //DATOS DEL VISITADOR
            "TIPO DE IDENTIFICACIÓN",
            "IDENTIFICACIÓN",
            "NOMBRE O RAZON SOCIAL",
            "COSTO DEL SERVICIO",
            "FECHA DE FINALIZADO EL SERVICIO",
            'DIA DE FACTURACIÓN',
            'DIA DE PAGO',

            //DATOS DEL OPERADOR
            "OPERADOR",
            "FECHA DE FINALIZADO EL SERVICIO",

            //DATOS DEL EVALUADO
            "CODE",
            "FECHA DE SOLICITUD",
            "TIPO DE SERVICIO",
            "TIPO DE PRUEBA",
            "FECHA DE POLIGRAFIA",
            "FECHA DE VISITA",
            "EVALUADO",
            "IDENTIFICACIÓN",
            "CARGO",
            "TELEFONO",
            "DIRECCIÓN",
            "CIUDAD",
            "COMENTARIO DEL CLIENTE",
            "COMENTARIO DEL OPERADOR",
            "COMENTARIO DEL PROVEEDOR",
            "COMENTARIO DEL OPERADOR AL POLIGRAFISTA",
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

    public function styles (Worksheet $sheet)
    {
        //COLUMNAS DEL SOLICITANTE
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'DATOS DEL SOLICITANTE');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('E26B0A');
        $sheet->getStyle('F')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
        $sheet->getStyle('A2:H2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'FABF8F'
                ]
            ]
        ]);

        //COLUMNAS DEL POLIGRAFISTA
        $sheet->mergeCells('I1:O1');
        $sheet->setCellValue('I1', 'DATOS DEL POLIGRAFISTA');
        $sheet->getStyle('I1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I1')->getFont()->setBold(true);
        $sheet->getStyle('I1')->getFill()->setFillType('solid')->getStartColor()->setARGB('B7DEE8');
        $sheet->getStyle('L')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
        $sheet->getStyle('I2:O2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'DAEEF3'
                ]
            ]
        ]);

        //COLUMNAS DEL VISITADOR
        $sheet->mergeCells('P1:V1');
        $sheet->setCellValue('P1', 'DATOS DEL VISITADOR');
        $sheet->getStyle('P1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('P1')->getFont()->setBold(true);
        $sheet->getStyle('P1')->getFill()->setFillType('solid')->getStartColor()->setARGB('CCC0DA');
        $sheet->getStyle('S')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
        $sheet->getStyle('P2:V2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'E4DFEC'
                ]
            ]
        ]);

        //COLUMNAS DEL OPERADOR
        $sheet->mergeCells('W1:X1');
        $sheet->setCellValue('W1', 'DATOS DEL OPERADOR');
        $sheet->getStyle('W1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('W1')->getFont()->setBold(true);
        $sheet->getStyle('W1')->getFill()->setFillType('solid')->getStartColor()->setARGB('C4D79B');
        $sheet->getStyle('W2:X2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'D8E4BC'
                ]
            ]
        ]);

        //COLUMNAS DEL EVALUADO
        $sheet->mergeCells('Y1:AT1');
        $sheet->setCellValue('Y1', 'DATOS DEL EVALUADO');
        $sheet->getStyle('Y1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Y1')->getFont()->setBold(true);
        $sheet->getStyle('Y1')->getFill()->setFillType('solid')->getStartColor()->setARGB('95B3D7');
        $sheet->getStyle('Y2:AT2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'C5D9F1'
                ]
            ]
        ]);

        //COLUMNAS DE FACTURACION
        $sheet->mergeCells('AU1:AW1');
        $sheet->setCellValue('AU1', 'DATOS DE FACTURACIÓN');
        $sheet->getStyle('AU1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AU1')->getFont()->setBold(true);
        $sheet->getStyle('AU1')->getFill()->setFillType('solid')->getStartColor()->setARGB('C4BD97');
        $sheet->getStyle('AU2:AW2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'DDD9C4'
                ]
            ]
        ]);

        //COLUMNAS DE CUENTAS POR PAGAR
        $sheet->mergeCells('AX1:BA1');
        $sheet->setCellValue('AX1', 'DATOS DE CUENTAS POR PAGAR');
        $sheet->getStyle('AX1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AX1')->getFont()->setBold(true);
        $sheet->getStyle('AX1')->getFill()->setFillType('solid')->getStartColor()->setARGB('E6B8B7');
        $sheet->getStyle('AX2:BA2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'F2DCDB'
                ]
            ]
        ]);

        //PONER BORDE A TODA LA TABLA
        $sheet->getStyle('A2:BA'.$sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' =>[
                    'borderStyle' => 'thin'
                ]
            ]
        ]);

        $sheet->getStyle('A3')->applyFromArray([

        ]);
    }

    // ================================
    // map() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria
    // ================================
    public function map($row): Array
    {
        $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';
        $services = json_decode($row->company_services,true);
        $type_service = json_decode($row->company_type_of_test, true);


        $polygraphy_cost = "";
        $visit_cost = "";

        switch ($row->type_service) {
            case 'Poligrafia':
                    if($type_service[$row->type_of_test] == "0")
                    {
                        $sevice_cost = $services[$row->type_service];
                    }else
                    {
                        $sevice_cost = $type_service[$row->company_type_of_test];
                    }
                    $service_polygraphy = json_decode($row->provider_polygraphy_services,true);
                    $polygraphy_cost = $service_polygraphy[$row->type_service] ?? 0;
                break;

            case 'Visita domiciliaria':
                    $service_visit = json_decode($row->provider_visit_services,true);
                    $visit_cost = $service_visit[$row->type_service] ?? 0;
                    $sevice_cost = $services[$row->type_service];
                break;

            default:
                $sevice_cost = $services[$row->type_service];
                break;
        }


        $factura = "";
        if (($row->provider_polygraphy_type_of_invoice == "Factura" || $row->provider_visit_type_of_invoice == "Factura") && $row->num_fact_supplier) {
            $factura = "FA" . $row->num_fact_supplier;
        } elseif (($row->provider_polygraphy_type_of_invoice == "Cuenta de cobro" || $row->provider_visit_type_of_invoice == "Cuenta de cobro") && $row->num_fact_supplier) {
            $factura = "CC" . $row->num_fact_supplier;
        }


        $polygraphy_payment = ($row->provider_polygraphy_payment_days == 0 and $row->provider_polygraphy_payment_days != null) ? "Inmediato" : $row->provider_polygraphy_payment_days;
        $visit_payment      = ($row->provider_visit_payment_days  == 0 and $row->provider_visit_payment_days != null) ? "Inmediato" : $row->provider_visit_payment_days;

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

            //datos del poligrafista
            $row->provider_polygraphy_type,
            $row->provider_polygraphy_identification_number,
            $row->provider_polygraphy_name,
            $polygraphy_cost,
            $row->date_of_polygraphy_finalized,
            $row->provider_polygraphy_billing_time,
            $polygraphy_payment,

            //datos del visitador
            $row->provider_visit_type,
            $row->provider_visit_identification_number,
            $row->provider_visit_name,
            $visit_cost,
            $row->date_of_visit_finalized,
            $row->provider_visit_billing_time,
            $visit_payment,

            //datos del operador
            $operador,
            $row->date_end_service,

            //datos del evaluado
            $row->code,
            $row->created_at,
            $row->type_service,
            $row->type_of_test,
            $row->date_of_polygraphy,
            $row->date_of_visit,
            $row->name_of_the_evaluated,
            $row->identification_number,
            $row->workstation,
            $row->phone_1 . " - ". $row->phone_2,
            $row->address,
            $row->city,
            $row->customer_comment,
            $row->operador_comment,
            $row->supplier_comment,
            $row->operador_to_supplier_comment,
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
