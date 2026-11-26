<?php

namespace App\Exports\Reports;

use App\Models\ServiceRequestModel;
use App\Services\ServiceRequests;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
ini_set('memory_limit', '-1');

class AdministrativeReports implements FromCollection, WithCustomStartCell, WithHeadings, ShouldAutoSize,WithStyles,WithMapping,WithEvents
{
    public $filters;


    public function __construct($filters)
    {
        $this->filters = $filters;
    }
    // ================================
    // collection() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria, Estudio de seguridad, Estudio de confiabilidad
    // ================================
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $this->filters['array_type_service'] = ['Poligrafia', 'Estudio de seguridad','Visita domiciliaria','Estudio de confiabilidad'];
        if($this->filters['payment_supplier'] == "")
        {
            $this->filters['array_payment_supplier'] = ServiceRequestModel::PAYMENT_SUPPLIER;
        }
        $this->filters['status'] = 'Realizado';
        return ServiceRequests::generalreports($this->filters);
    // ================================
    // FIN collection() — LEGACY
    // ================================
    }

    public function startCell():string
    {
        return 'A2';
    }

    public function headings():array
    {
        return [

            //poligrafista
            'TIPO DE IDENTIFICACION',
            'IDENTIFICACION',
            'NOMBRE O RAZON SOCIAL',
            'COSTO DEL SERVICIO',
            'COSTO TIPO DE PRUEBA',
            'ARL',
            'DIA DE FACTURACIÓN',
            'DIA DE PAGO',
            'TIPO DE FACTURA',

            //visitador
            'TIPO DE IDENTIFICACION',
            'IDENTIFICACION',
            'NOMBRE O RAZON SOCIAL',
            'COSTO DEL SERVICIO',
            'COSTO TIPO DE PRUEBA',
            'ARL',
            'DIA DE FACTURACIÓN',
            'DIA DE PAGO',
            'TIPO DE FACTURA',

            //empresa solicitante
            'TIPO DE IDENTIFICACION',
            'IDENTIFICACION',
            'NOMBRE O RAZON SOCIAL',
            'CORREO',
            'SOLICITANTE',
            'CORREO SOLICITANTE',

            //operador
            'OPERADOR',
            'FECHA DE FINALIZADO EL SERVICIO',

            //datos del evaluado
            'CODE',
            'FECHA DE SOLICITUD',
            'TIPO DE SERVICIO',
            'TIPO DE PRUEBA',
            'FECHA DE POLIGRAFIA',
            'FECHA DE POLIGRAFIA FINALIZADO',
            'FECHA DE VISITA',
            'FECHA DE VISITA FINALIZADO',
            'EVALUADO',
            'IDENTIFICACION',
            'CARGO',
            'TELEFONO',
            'DIRECCION',
            'CIUDAD',

            //datos de facturación
            'NUMERO DE FACTURA O CUENTA DE COBRO',
            'CONSECUTIVO DE SIIGO',
            'ESTADO DE FACTURA',
            'FECHA MODIFICACION DE NUMERO DE FACTURA'
        ];
    }

    public function styles (Worksheet $sheet)
    {
        //COLUMNAS DEL POLIGRAFISTA
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'DATOS DEL POLIGRAFISTA');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('F79646');
        $sheet->getStyle('D')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
        $sheet->getStyle('A2:I2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'FFC247'
                ]
            ]
        ]);

        //COLUMNAS DEL VISITADOR
        $sheet->mergeCells('J1:R1');
        $sheet->setCellValue('J1', 'DATOS DEL VISITADOR');
        $sheet->getStyle('J1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J1')->getFont()->setBold(true);
        $sheet->getStyle('J1')->getFill()->setFillType('solid')->getStartColor()->setARGB('76933C');
        $sheet->getStyle('M')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
        $sheet->getStyle('J2:R2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => '92D050'
                ]
            ]
        ]);

        //COLUMNAS DEL SOLICITANTE
        $sheet->mergeCells('S1:X1');
        $sheet->setCellValue('S1', 'DATOS DEL SOLICITANTE');
        $sheet->getStyle('S1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('S1')->getFont()->setBold(true);
        $sheet->getStyle('S1')->getFill()->setFillType('solid')->getStartColor()->setARGB('538DD5');
        $sheet->getStyle('S2:X2')->applyFromArray([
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

        //COLUMNAS DEL OPERADOR
        $sheet->mergeCells('Y1:Z1');
        $sheet->setCellValue('Y1', 'DATOS DEL OPERADOR');
        $sheet->getStyle('Y1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Y1')->getFont()->setBold(true);
        $sheet->getStyle('Y1')->getFill()->setFillType('solid')->getStartColor()->setARGB('B1A0C7');
        $sheet->getStyle('Y2:Z2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'CCC0DA'
                ]
            ]
        ]);

        //COLUMNAS DEL EVALUADO
        $sheet->mergeCells('AA1:AN1');
        $sheet->setCellValue('AA1', 'DATOS DEL EVALUADO');
        $sheet->getStyle('AA1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AA1')->getFont()->setBold(true);
        $sheet->getStyle('AA1')->getFill()->setFillType('solid')->getStartColor()->setARGB('92CDDC');
        $sheet->getStyle('AA2:AN2')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'argb' => 'B7DEE8'
                ]
            ]
        ]);

        //COLUMNAS DEL FACTURACION
        $sheet->mergeCells('AO1:AR1');
        $sheet->setCellValue('AO1', 'DATOS DEL FACTURACIÓN');
        $sheet->getStyle('AO1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AO1')->getFont()->setBold(true);
        $sheet->getStyle('AO1')->getFill()->setFillType('solid')->getStartColor()->setARGB('C4BD97');
        $sheet->getStyle('AO2:AR2')->applyFromArray([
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

        $sheet->getStyle('A1:AR'.$sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' =>[
                    'borderStyle' => 'thin'
                ]
            ]
        ]);
        $sheet->getStyle('AR')->getNumberFormat()->setFormatCode('dd/mmm/yyyy hh:mm:ss AM/PM');
        $sheet->getStyle('A3')->applyFromArray([

        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->setAutoFilter('A2:AN2');
            },
        ];
    }

    // ================================
    // map() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria (costos de proveedor)
    // ================================
    public function map($row): Array
    {
        $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';

        $polygraphy_cost = json_decode($row->provider_polygraphy_services,true)[$row->type_service] ?? '';
        $polygraphy_service_cost = $polygraphy_cost;

        $visit_cost = json_decode($row->provider_visit_services,true)[$row->type_service] ?? '';
        $visit_service_cost = $visit_cost;

        $factura = "";
        if($row->provider_polygraphy_type_of_invoice == "Factura" AND $row->num_fact_supplier)
        {
            $factura = "FA".$row->num_fact_supplier;
        }elseif($row->provider_polygraphy_type_of_invoice == "Cuenta de cobro" AND $row->num_fact_supplier)
        {
            $factura = "CC".$row->num_fact_supplier;
        }

        if($row->provider_visit_type_of_invoice == "Factura" AND $row->num_fact_supplier)
        {
            $factura = "FA".$row->num_fact_supplier;
        }elseif($row->provider_visit_type_of_invoice == "Cuenta de cobro" AND $row->num_fact_supplier)
        {
            $factura = "CC".$row->num_fact_supplier;
        }

        $pago = "";
        if($row->provider_polygraphy_payment_days == 0)
        {
            $pago = "Inmediato";
        }
        else
        {
            $pago = $row->provider_polygraphy_payment_days;
        }

        return [
            //poligrafista
            $row->provider_polygraphy_type,
            $row->provider_polygraphy_identification_number,
            $row->provider_polygraphy_name,
            $polygraphy_service_cost,
            $row->provider_polygraphy_type_of_test,
            $row->provider_polygraphy_arl,
            $row->provider_polygraphy_billing_time,
            $pago,
            $row->provider_polygraphy_type_of_invoice,

            //visitador
            $row->provider_visit_type,
            $row->provider_visit_identification_number,
            $row->provider_visit_name,
            $visit_service_cost,
            $row->provider_visit_type_of_test,
            $row->provider_visit_arl,
            $row->provider_visit_billing_time,
            $row->provider_visit_payment_days,
            $row->provider_visit_type_of_invoice,

            //empresa solicitante
            $row->company_type,
            $row->company_nit,
            $row->companies,
            $row->company_email,
            $row->client_name . " " . $row->client_lastname,
            $row->client_email,

            //operador
            $operador,
            $row->date_end_service,

            //evaluado
            $row->code,
            $row->created_at,
            $row->type_service,
            $row->type_of_test,
            $row->date_of_polygraphy,
            $row->date_of_polygraphy_finalized,
            $row->date_of_visit,
            $row->date_of_visit_finalized,
            $row->name_of_the_evaluated,
            $row->identification_number,
            $row->workstation,
            $row->phone_1 . " - ". $row->phone_2,
            $row->address,
            $row->city,

            //datos de facturación
            $factura,
            $row->num_siigo,
            $row->status_payment_supplier,
            $row->date_modify_num_siigo,
        ];
    // ================================
    // FIN map() — LEGACY
    // ================================
    }
}
