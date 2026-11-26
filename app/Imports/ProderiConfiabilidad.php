<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\ServiceRequestModel;
use App\Models\ProviderModel;

class ProderiConfiabilidad implements ToCollection,WithHeadingRow, WithMultipleSheets
{
    // ================================
    // collection() — LEGACY tipos de servicio: Estudio de confiabilidad
    // ================================
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        DB::beginTransaction();
        foreach ($collection as $row) {
            // dd($row);
            try {
                $client = User::select('id',"name")->where('email', $row['correo_del_cliente'])->first();
                $provider_visit_id = NULL;
                $provider_polygraphy_id = NULL;
                $date_visit = null;
                $date_polyhraphy = null;
                $provider_visitador = ProviderModel::select('id','name')->where('name', $row['visitador_asignado'])->first();
                $provider_poligrafista = ProviderModel::select('id','name')->where('name', $row['poligrafista_asignado'])->first();

                if($provider_visitador != null AND $provider_visitador != "")
                {
                    $provider_visit_id = $provider_visitador->id;
                }

                if($provider_poligrafista != null AND $provider_poligrafista != "")
                {
                    $provider_polygraphy_id = $provider_poligrafista->id;
                }

                $results = [
                    ""              => "Sin Definir",
                    "Favorable"     => "Favorable",
                    "Desfavorable"   => "Desfavorable"
                ];

                $result = in_array($row['resultado'], array_keys($results)) ? $results[$row['resultado']] : NULL;

                if($row['fecha_de_visita'])
                {
                    $date_visit = $this->convertTime($row['fecha_de_visita']);
                }

                if($row['fecha_de_poligrafia'])
                {
                    $date_polyhraphy = $this->convertTime($row['fecha_de_poligrafia']);
                }

                $status = [
                    "Pendiente"                         => "Pendiente",
                    "Realizada"                         => "Realizado",
                    "Cancelada"                         => "Cancelada",
                    "No se presentó"                    => "No se presento",
                    "No se presentï¿½"                  => "No se presento",
                    "Cancelada por el cliente"          => "Cancelada por el cliente",
                    "Visita domiciliaria agendada"      => "Visita domiciliaria agendada",
                    "Visita domiciliaria reprogramada"  => "Visita domiciliaria reprogramada",
                    "Vetting Realizado"                 => "Vetting realizado",
                    "Poligrafía agendada"               => "Poligrafia agendada",
                    "Poligrafía realizada"              => "Poligrafia realizada"
                ];

                $statu = in_array($row['estado_de_solicitud'], array_keys($status)) ? $status[$row['estado_de_solicitud']] : 'Sin defsinir';

                $data = [
                    'user_id'                   => $client?->id ?? null,
                    'user_operador_id'          => '9d114ce6-5c6e-4f76-98f7-87f1923ad91f',
                    'code'                      => $row['code'],
                    'created_at'                => $this->convertTime($row['fecha_de_solicitud']),
                    'type_service'              => 'Estudio de confiabilidad',
                    'status'                    => $statu,
                    'name_of_the_evaluated'     => $row['nombre_del_evaluado'],
                    'city'                      => $row['ciudad'],
                    'identification_number'     => $row['cedula'],
                    'workstation'               => $row['cargo'],
                    'phone_1'                   => $row['telefono_1'],
                    'address'                   => $row['direccion'],
                    'phone_2'                   => $row['telefono_2'],
                    'customer_comment'          => $row['comentarios_del_cliente'],
                    'operador_comment'          => $row['comentarios_de_agendadora'],
                    'supplier_comment'          => $row['comentarios_del_poligrafista'],
                    'supplier_result_document'  => $row['informe_del_poligrafista'],
                    'formats'                   => $row['formatos'],
                    'result'                    => $result,
                    'supplier_result_document'  => $row['informe_del_poligrafista'],
                    'updated_at'                => $this->convertTime($row['modificado']),
                ];

                if($date_visit != "" AND $date_visit != null)
                    $data['date_of_visit']      =  $date_visit;
                if($provider_visit_id != "" AND $provider_visit_id != null)
                    $data['provider_visit_id']  = $provider_visit_id;
                if($date_polyhraphy != "" AND $date_polyhraphy != null)
                    $data['date_of_polygraphy']      =  $date_polyhraphy;
                if($provider_polygraphy_id != "" AND $provider_polygraphy_id != null)
                    $data['provider_polygraphy_id']  = $provider_polygraphy_id;
                if($row['informe_de_resultado'] != "" AND $row['informe_de_resultado'] != null)
                    $data['result_document']    = $row['informe_de_resultado'];

                $service = ServiceRequestModel::create($data);

                if($row['tipo_de_prueba'])
                {
                    $service->polygraphRequest()->create([
                        'type_of_test' => $row['tipo_de_prueba']
                    ]);
                }

            } catch (\Throwable $th) {
                dd([
                    "code" => $row['code'],
                    "row" => $row,
                    "fecha_poli" => $date_polyhraphy,
                    "fecha_visit" => $date_visit,
                    "statu" => $statu,
                    "status_row" => $row['estado_de_solicitud'],
                    "provider_polygraphy_id" => $provider_polygraphy_id,
                    "provider_visit_id" => $provider_visit_id,
                    "provider_visit" => $row['visitador_asignado'],
                    "provider_polygraphy" => $row['poligrafista_asignado'],
                    "result" => $result,
                    "results" => $row['resultado'],
                    "error" => $th->getMessage()
                ]);
            }
        }
        DB::commit();
    // ================================
    // FIN collection() — LEGACY
    // ================================
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    private function convertTime ($time)
    {
        if($time == "" || $time == null ||$time == 'null')
            return null;
        $fechaCsv = floatval( str_replace(",",".", $time));
        return  Date::excelToDateTimeObject($fechaCsv);
    }

}
