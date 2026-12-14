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
            'DIA DE FACTURACIÓN',
            'DIA DE PAGO',

            'OPERADOR',
            'FECHA DE FINALIZADO EL SERVICIO',


            'CODE',
            'FECHA DE SOLICITUD',
            'TIPO DE SERVICIO',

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
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'DATOS DEL SOLICITANTE');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('F79646');
        $sheet->getStyle('G')->getNumberFormat()->setFormatCode('#,##0 [$COP]');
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

        //COLUMNAS DEL OPERADOR
        $sheet->mergeCells('J1:K1');
        $sheet->setCellValue('J1', 'DATOS DEL OPERADOR');
        $sheet->getStyle('J1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J1')->getFont()->setBold(true);
        $sheet->getStyle('J1')->getFill()->setFillType('solid')->getStartColor()->setARGB('9BBB59');
        $sheet->getStyle('J2:K2')->applyFromArray([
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
        $sheet->mergeCells('L1:T1');
        $sheet->setCellValue('L1', 'DATOS DEL EVALUADO');
        $sheet->getStyle('L1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('L1')->getFont()->setBold(true);
        $sheet->getStyle('L1')->getFill()->setFillType('solid')->getStartColor()->setARGB('95B3D7');
        $sheet->getStyle('L2:T2')->applyFromArray([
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
        $sheet->mergeCells('U1:W1');
        $sheet->setCellValue('U1', 'DATOS DEL FACTURACION');
        $sheet->getStyle('U1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('U1')->getFont()->setBold(true);
        $sheet->getStyle('U1')->getFill()->setFillType('solid')->getStartColor()->setARGB('B1A0C7');
        $sheet->getStyle('U2:W2')->applyFromArray([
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


        $sheet->getStyle('A2:W'.$sheet->getHighestRow())->applyFromArray([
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
                $event->sheet->setAutoFilter('A2:W2');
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
            $row->company_billing_time,
            $pago,

            $operador,
            $row->date_end_service,

            $row->code,
            $row->created_at,

            $row->type_service,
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
