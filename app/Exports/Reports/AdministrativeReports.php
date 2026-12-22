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
        $this->filters['array_type_service'] = ServiceRequestModel::TYPE_SERVICE;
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

    public function styles(Worksheet $sheet)
    {
        foreach ([
            ['A', 'F', 'DATOS DEL SOLICITANTE', 'C5D9F1'],
            ['G', 'H', 'DATOS DEL OPERADOR', 'CCC0DA'],
            ['I', 'Q', 'DATOS DEL EVALUADO', 'B7DEE8'],
            ['R', 'U', 'DATOS DE FACTURACIÓN', 'DDD9C4'],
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
        $sheet->getStyle('A1:U' . max(2, $sheet->getHighestRow()))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);
        $sheet->getStyle('U')->getNumberFormat()->setFormatCode('dd/mmm/yyyy hh:mm:ss AM/PM');
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->setAutoFilter('A2:U2');
            },
        ];
    }

    // ================================
    // map() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria (costos de proveedor)
    // ================================
    public function map($row): Array
    {
        $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';

        return [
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
            $row->name_of_the_evaluated,
            $row->identification_number,
            $row->workstation,
            $row->phone_1 . " - ". $row->phone_2,
            $row->address,
            $row->city,

            //datos de facturación
            $row->num_fact_supplier ?? '',
            $row->num_siigo,
            $row->status_payment_supplier,
            $row->date_modify_num_siigo,
        ];
    // ================================
    // FIN map() — LEGACY
    // ================================
    }
}
