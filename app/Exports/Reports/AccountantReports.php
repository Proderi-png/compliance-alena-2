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
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\ServiceRequestModel;
ini_set('memory_limit', '-1');

class AccountantReports implements FromCollection, WithCustomStartCell, WithHeadings, ShouldAutoSize,WithStyles,WithMapping,WithEvents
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
        if($this->filters['status_accounting'] == "")
        {
            $this->filters['array_status_accounting'] = ServiceRequestModel::STATUS_ACCOUNTING;
        }
        $this->filters['status'] = 'Realizado';
        return ServiceRequests::generalreports($this->filters);
    }

    public function startCell():string
    {
        return 'A2';
    }

    public function headings():array
    {
        return [
            'TIPO DE IDENTIFICACIÓN',
            'IDENTIFICACION',
            'NOMBRE O RAZON SOCIAL',
            'CORREO',
            'SOLICITANTE',
            'CORREO SOLICITANTE',
            'COSTO DEL SERVICIO',
            'COSTO TIPO DE PRUEBA',
            'DIA DE FACTURACIÓN',
            'DIA DE PAGO',

            'OPERADOR',
            'FECHA DE FINALIZADO EL SERVICIO',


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

            'NUMERO DE FACTURA',
            'ESTADO DE FACTURA',
            'FECHA MODIFICACION DE NUMERO DE FACTURA'
        ];
    }

    public function styles (Worksheet $sheet)
    {
        //COLUMNAS DEL POLIGRAFISTA
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'DATOS DEL SOLICITANTE');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('F79646');
        $sheet->getStyle('G')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
        $sheet->getStyle('A2:J2')->applyFromArray([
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

        //COLUMNAS DEL OPERADOR
        $sheet->mergeCells('K1:L1');
        $sheet->setCellValue('K1', 'DATOS DEL OPERADOR');
        $sheet->getStyle('K1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K1')->getFont()->setBold(true);
        $sheet->getStyle('K1')->getFill()->setFillType('solid')->getStartColor()->setARGB('9BBB59');
        $sheet->getStyle('K2:L2')->applyFromArray([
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

        //COLUMNAS DEL EVALUADO
        $sheet->mergeCells('M1:Z1');
        $sheet->setCellValue('M1', 'DATOS DEL EVALUADO');
        $sheet->getStyle('M1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('M1')->getFont()->setBold(true);
        $sheet->getStyle('M1')->getFill()->setFillType('solid')->getStartColor()->setARGB('95B3D7');
        $sheet->getStyle('M2:Z2')->applyFromArray([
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

        //COLUMNAS DEL FACTURACIÓN
        $sheet->mergeCells('AA1:AC1');
        $sheet->setCellValue('AA1', 'DATOS DEL FACTURACION');
        $sheet->getStyle('AA1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AA1')->getFont()->setBold(true);
        $sheet->getStyle('AA1')->getFill()->setFillType('solid')->getStartColor()->setARGB('B1A0C7');
        $sheet->getStyle('AA2:AC2')->applyFromArray([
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


        $sheet->getStyle('A2:AC'.$sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' =>[
                    'borderStyle' => 'thin'
                ]
            ]
        ]);
        $sheet->getStyle('A3')->applyFromArray([

        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->setAutoFilter('A2:Y2');
            },
        ];
    }

    public function map($row): Array
    {
        $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';
        $cost = json_decode($row->company_services,true)[$row->type_service] ?? '';
        $service_cost = $cost;

        $pago = "";
        if($row->company_payment_days == 0)
        {
            $pago = "Inmediato";
        }else
        {
            $pago = $row->company_payment_days;
        }
        return [

            $row->company_type,
            $row->company_nit,
            $row->companies,
            $row->company_email,
            $row->client_name . " " . $row->client_lastname,
            $row->client_email,
            $service_cost,
            $row->company_type_of_test,
            $row->company_billing_time,
            $pago,

            $operador,
            $row->date_end_service,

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

            $row->num_fact,
            $row->status_accounting,
            $row->date_modify_num_fact,
        ];
    }
}
