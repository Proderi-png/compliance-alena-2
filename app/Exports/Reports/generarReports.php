<?php

namespace App\Exports\Reports;

use App\Services\ServiceRequests;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithMapping;
ini_set('memory_limit', '-1');

class generarReports implements FromCollection, WithCustomStartCell, WithHeadings, ShouldAutoSize,WithStyles,WithMapping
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
        return 'A1';
    }

    public function headings():array
    {
        if(Auth::user()->operador != 1)
        {
            return [
                "Code",
                "Fecha de solicitud",
                "Operador",
                "Empresa",
                "Usuario",
                "Proveedor de poligrafia",
                "Proveedor de visita",
                "Tipo de servicio",
                "Tipo de prueba",
                "Evaluado",
                "Identificación",
                "Cargo",
                "Teléfono",
                "Dirección",
                "Ciudad",
                "Centro de costo",
                "Comentario del Cliente",
                "Comentario del Operador",
                "Comentario del Proveedor",
                "Comentario del Operador al Proveedor",
                "Comentario del Operador al Cliente",
                "Formatos",
                "Concepto",
                "Informe",
                "Informe del proveedor",
                "Estado de la solicitud del proveedor",
                "Fecha de poligrafia",
                "Fecha de poligrafia finalizado",
                "Fecha de visita",
                "Fecha de visita finalizado",
                "Numero de factura",
                "Estado de la factura",
                "Fecha modificación de numero de factura",
                "Consecutivo SIIGO",
                "Numero de factura o cuenta de cobro",
                "Estado de pago al proveedor",
                "Fecha modificación de consecutivo SIIGO",
                "Fecha de finalizado el servicio",
                "Estado"
            ];
        }else
        {
            return [
                "Code",
                "Fecha de solicitud",
                "Tipo de servicio",
                "Tipo de prueba",
                "Evaluado",
                "Identificación",
                "Cargo",
                "Teléfono",
                "Dirección",
                "Ciudad",
                "Centro de costo",
                "Comentario del Cliente",
                "Comentario del Operador",
                "Formatos",
                "Concepto",
                "Informe",
                "Fecha de poligrafia",
                "Fecha de visita",
                "Estado"
            ];
        }

    }

    public function styles (Worksheet $sheet)
    {
        if(Auth::user()->operador != 1)
        {
            $colum = 'AL';
        }else
        {
            $colum = 'R';
        }
        $sheet->getStyle('A1:'.$colum.'1')->applyFromArray([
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

        $sheet->getStyle('A1:'.$colum.$sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' =>[
                    'borderStyle' => 'thin'
                ]
            ]
        ]);
        $sheet->getStyle('A2')->applyFromArray([

        ]);
    }

    public function map($row): Array
    {
        if(Auth::user()->operador != 1)
        {
            $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';
            return [
                $row->code,
                $row->created_at,
                $operador,
                $row->companies,
                $row->client_name . " " . $row->client_lastname,
                $row->provider_polygraphy_name ?? '',
                $row->provider_visit_name ?? '',
                $row->type_service,
                $row->type_of_test,
                $row->name_of_the_evaluated,
                $row->identification_number,
                $row->workstation,
                $row->phone_1 . " - ". $row->phone_2,
                $row->address,
                $row->city,
                $row->cost_center ?? '',
                $row->customer_comment,
                $row->operador_comment,
                $row->supplier_comment,
                $row->operador_to_supplier_comment,
                $row->operador_to_customer_comment,
                $this->convertUrl($row->formats),
                $row->result,
                $this->reportsUrl($row->code),
                $this->supplierUrl($row->supplier_result_document),
                $row->supplier_status,
                $row->date_of_polygraphy,
                $row->date_of_polygraphy_finalized,
                $row->date_of_visit,
                $row->date_of_visit_finalized,
                $row->num_fact,
                $row->status_accounting,
                $row->date_modify_num_fact,
                $row->num_siigo,
                $row->num_fact_supplier,
                $row->status_payment_supplier,
                $row->date_modify_num_siigo,
                $row->date_end_service,
                $row->status,
            ];
        }else
        {
            return [
                $row->code,
                $row->created_at,
                $row->type_service,
                $row->type_of_test,
                $row->name_of_the_evaluated,
                $row->identification_number,
                $row->workstation,
                $row->phone_1 . " - ". $row->phone_2,
                $row->address,
                $row->city,
                $row->cost_center ?? '',
                $row->customer_comment,
                $row->operador_comment,
                $this->convertUrl($row->formats),
                $row->result,
                $this->reportsUrl($row->code),
                $row->date_of_polygraphy,
                $row->date_of_visit,
                $row->status,
            ];
        }

    }

    private function convertUrl($formats)
    {
        if(!$formats == "" OR $formats == null OR $formats == "null" OR $formats == "undefined" OR $formats == []){
            return '';
        }

        if(!is_array($formats))
        {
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

