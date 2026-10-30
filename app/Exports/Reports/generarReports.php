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

class generarReports implements FromCollection, WithCustomStartCell, WithHeadings, ShouldAutoSize, WithStyles, WithMapping
{
    public $filters;
    public $isClientAdmin;

    public function __construct($filters, $isClientAdmin = false)
    {
        $this->filters      = $filters;
        $this->isClientAdmin = $isClientAdmin;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return ServiceRequests::generalreports($this->filters);
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function headings(): array
    {
        if ($this->isClientAdmin) {
            return [
                "Code",
                "Fecha de solicitud",
                "Empresa",
                "Usuario",
                "Tipo de servicio",
                "Evaluado",
                "Identificación",
                "Contraparte",
                "Cargo",
                "Ciudad",
                "Comentario del Cliente",
                "Formatos",
                "Informe",
                "Concepto",
                "¿Es PEP?",
                "Fecha de finalizado el servicio",
                "Persona de contacto",
                "Cargo de la persona de contacto",
                "Correo de la persona de contacto",
                "Estado",
                "Fecha paso a DDI",
                "Motivo paso a DDI",
                "Comentario del Operador",
                "Observación",
            ];
        }

        return [
            "Code",
            "Fecha de solicitud",
            "Operador",
            "Empresa",
            "Usuario",
            "Tipo de servicio",
            "Evaluado",
            "Identificación",
            "Contraparte",
            "Cargo",
            "Ciudad",
            "Comentario del Cliente",
            "Formatos",
            "Informe",
            "Documento Proveedor",
            "Concepto",
            "¿Es PEP?",
            "Estado del proveedor",
            "Fecha de finalizado el servicio",
            "Persona de contacto",
            "Cargo de la persona de contacto",
            "Correo de la persona de contacto",
            "Estado",
            "Fecha paso a DDI",
            "Motivo paso a DDI",
            "Comentario del Operador",
            "Observación",
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $colum = $this->isClientAdmin ? 'X' : 'AA';
        $sheet->getStyle('A1:' . $colum . '1')->applyFromArray([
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

        $sheet->getStyle('A1:' . $colum . $sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin'
                ]
            ]
        ]);
        $sheet->getStyle('A2')->applyFromArray([

        ]);
    }

    public function map($row): array
    {
        $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';

        if ($this->isClientAdmin) {
            return [
                $row->code,
                $row->created_at,
                $row->companies,
                $row->client_name . " " . $row->client_lastname,
                $row->type_service,
                $row->name_of_the_evaluated,
                $row->identification_number,
                $row->counterparty,
                $row->workstation,
                $row->city,
                $row->customer_comment,
                $this->convertUrl($row->formats),
                $this->reportsUrl($row->code),
                $row->result,
                $row->is_pep ?? 'No',
                $row->date_end_service,
                $row->contact_person_name,
                $row->contact_person_position,
                $row->contact_person_email,
                $row->status,
                $row->intensified_at ?? '',
                $row->intensified_reason ?? '',
                $row->operador_to_customer_comment ?? '',
                $row->observacion ?? '',
            ];
        }

        return [
            $row->code,
            $row->created_at,
            $operador,
            $row->companies,
            $row->client_name . " " . $row->client_lastname,
            $row->type_service,
            $row->name_of_the_evaluated,
            $row->identification_number,
            $row->counterparty,
            $row->workstation,
            $row->city,
            $row->customer_comment,
            $this->convertUrl($row->formats),
            $this->reportsUrl($row->code),
            $this->supplierUrl($row->supplier_result_document),
            $row->result,
            $row->is_pep ?? 'No',
            $row->supplier_status,
            $row->date_end_service,
            $row->contact_person_name,
            $row->contact_person_position,
            $row->contact_person_email,
            $row->status,
            $row->intensified_at ?? '',
            $row->intensified_reason ?? '',
            $row->operador_to_customer_comment ?? '',
            $row->observacion ?? '',
        ];
    }

    private function convertUrl($formats)
    {
        if (!$formats == "" or $formats == null or $formats == "null" or $formats == "undefined" or $formats == []) {
            return '';
        }

        if (!is_array($formats)) {
            return $formats;
        }

        $format = json_decode($formats, true);
        foreach ($format as $key => $value) {
            $format[$key] = route('ope.documents.formats', ['base64' => base64_encode($value)]);
        }
        return json_encode($format);
    }

    private function reportsUrl($info)
    {
        if (!$info) {
            return '';
        }
        return route('ope.service-request.read-documents', ['base64' => base64_encode("code=" . $info)]);
    }

    private function supplierUrl($info)
    {
        if (!$info) {
            return '';
        }
        return route('ope.documents.supplier', ['base64' => base64_encode($info)]);
    }
}

