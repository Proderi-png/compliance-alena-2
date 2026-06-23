<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ServiceRequestExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{

    use Exportable;

    public $serviceRequests;

    public function __construct( Collection $serviceRequests)
    {
        $this->serviceRequests = $serviceRequests;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->serviceRequests;
    }

    public function headings(): array
    {
        return [
            'Código',
            'Tipo de servicio',
            'Nombre del evaluado',
            'Num. de identificación',
            'Cargo',
            'Celular',
            'Teléfono',
            'Dirección',
            'Ciudad',
            'Estado',
            '¿Es PEP?',
            'Resultado',
            'Documento de resultado',
            'Persona de contacto',
            'Cargo de la persona de contacto',
            'Correo de la persona de contacto',
            'Fecha de solicitud',
            'Tipo de prueba',
            'Centro de costo'
        ];
    }

    public function map($serviceRequests): array
    {
        return [
            $serviceRequests->code,
            $serviceRequests->type_service,
            $serviceRequests->name_of_the_evaluated,
            $serviceRequests->identification_number,
            $serviceRequests->workstation,
            $serviceRequests->phone_1,
            $serviceRequests->phone_2,
            $serviceRequests->address,
            $serviceRequests->city,
            $serviceRequests->status,
            $serviceRequests->is_pep ?? 'No',
            $serviceRequests->result,
            route('ope.service-request.read-documents', ['base64' => base64_encode('code='.$serviceRequests->code)]),
            $serviceRequests->contact_person_name ?? 'No aplica',
            $serviceRequests->contact_person_position ?? 'No aplica',
            $serviceRequests->contact_person_email ?? 'No aplica',
            $serviceRequests->created_at,
            $serviceRequests->polygraphRequest->type_of_test ?? 'No aplica',
            $serviceRequests->vettingRequest->cost_center ?? 'No aplica',

        ];
    }
}
