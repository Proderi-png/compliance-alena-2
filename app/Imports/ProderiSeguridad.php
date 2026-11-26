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

class ProderiSeguridad implements ToCollection,WithHeadingRow, WithMultipleSheets
{
    // ================================
    // collection() — LEGACY tipos de servicio: Estudio de seguridad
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
                $providerid = NULL;
                $date = null;
                $provider = ProviderModel::select('id','name')->where('name', $row['visitador_asignado'])->first();

                if($provider != null AND $provider != "")
                {
                    $providerid = $provider->id;
                }

                $results = [
                    ""              => "Sin Definir",
                    "Favorable"     => "Favorable",
                    "Desfavorable"   => "Desfavorable"
                ];

                $result = in_array($row['resultado'], array_keys($results)) ? $results[$row['resultado']] : NULL;

                if($row['fecha_de_visita'])
                {
                    $date = $this->convertTime($row['fecha_de_visita']);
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
                    "Vetting Realizado"                 => "Vetting realizado"
                ];

                $statu = in_array($row['estado_de_solicitud'], array_keys($status)) ? $status[$row['estado_de_solicitud']] : 'Sin defsinir';

                $data = [
                    'user_id'                   => $client?->id ?? null,
                    'user_operador_id'          => '9d114ce6-5c6e-4f76-98f7-87f1923ad91f',
                    'code'                      => $row['code'],
                    'created_at'                => $this->convertTime($row['fecha_de_solicitud']),
                    'type_service'              => 'Estudio de seguridad',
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
                    'supplier_comment'          => $row['comentarios_del_visitador'],
                    'supplier_result_document'  => $row['informe_del_visitador'],
                    'formats'                   => $row['formatos'],
                    'result'                    => $result,
                    'supplier_result_document'  => $row['informe_del_visitador'],
                    'updated_at'                => $this->convertTime($row['modificado']),
                ];

                if($date != "" AND $date != null)
                    $data['date_of_visit']      =  $date;
                if($providerid != "" AND $providerid != null)
                    $data['provider_visit_id']  = $providerid;
                if($row['informe_de_resultado'] != "" AND $row['informe_de_resultado'] != null)
                    $data['result_document']    = $row['informe_de_resultado'];

                $service = ServiceRequestModel::create($data);
                if($row['centro_de_costo'])
                {
                    $service->vettingRequest()->create([
                        'cost_center' => $row['centro_de_costo']
                    ]);
                }

            } catch (\Throwable $th) {
                dd([
                    "code" => $row['code'],
                    "row" => $row,
                    "fecha" => $date,
                    "statu" => $statu,
                    "status_row" => $row['estado_de_solicitud'],
                    "providerid" => $providerid,
                    "provider_id" => $row['visitador_asignado'],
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
