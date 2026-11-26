<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\ProviderModel;
use App\Models\ServiceRequestModel;


class ProderiPoligrafia implements ToCollection,WithHeadingRow, WithMultipleSheets
{
    // ================================
    // collection() — LEGACY tipos de servicio: Poligrafia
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
                $date = NULL;
                $provider = ProviderModel::select('id','name')->where('name',$row['poligrafista_asignado'])->first();

                if($provider)
                {
                    $providerid = $provider->id;
                }
                $results = [
                    ""                                      => "Sin Definir",
                    "Reacción significativa de engaño"      => "Reacción significativa de engaño",
                    "Reacciï¿½n significativa de engaï¿½o"      => "Reacción significativa de engaño",
                    "No reacción significativa de engaño"   => "No reacción significativa de engaño",
                    "No reacciï¿½n significativa de engaï¿½o"   => "No reacción significativa de engaño",
                    "No opinion"                            => "No opinion"
                ];

                $result = in_array($row['resultado'], array_keys($results)) ? $results[$row['resultado']] : 'Sin defsinir';

                if($row['fecha_de_poligrafia'])
                {
                    $date = $this->convertTime($row['fecha_de_poligrafia']);
                }

                $status = [
                    "Pendiente"                 => "Pendiente",
                    "Realizada"                 => "Realizado",
                    "Cancelada"                 => "Cancelada",
                    "No se presentó"            => "No se presento",
                    "No se presentï¿½"            => "No se presento",
                    "Poligrafía agendada"       => "Poligrafia agendada",
                    "Poligrafï¿½a agendada"       => "Poligrafia agendada",
                    "Poligrafía reprogramada"   => "Poligrafia reprogramada",
                    "Poligrafï¿½a reprogramada"   => "Poligrafia reprogramada",
                    "Cancelada por el cliente"  => "Cancelada por el cliente",
                ];

                $statu = in_array($row['estado_de_solicitud'], array_keys($status)) ? $status[$row['estado_de_solicitud']] : 'Sin defsinir';

                $service = ServiceRequestModel::create([
                    'user_id'                   => $client?->id ?? null,
                    'user_operador_id'          => '9d114ce6-5c6e-4f76-98f7-87f1923ad91f',
                    'provider_polygraphy_id'    => $providerid,
                    'code'                      => $row['code'],
                    'created_at'                => $this->convertTime($row['fecha_de_solicitud']),
                    'date_of_polygraphy'        => $date,
                    'type_service'              => 'Poligrafia',
                    'status'                    => $statu,
                    'name_of_the_evaluated'     => $row['nombre_del_evaluado'],
                    'city'                      => $row['ciudad'],
                    'phone_1'                   => $row['telefono_1'],
                    'identification_number'     => $row['cedula'],
                    'workstation'               => $row['cargo'],
                    'address'                   => $row['direccion'],
                    'phone_2'                   => $row['telefono_2'],
                    'customer_comment'          => $row['comentarios_del_cliente'],
                    'operador_comment'          => $row['comentarios_de_agendadora'],
                    'supplier_comment'          => $row['comentarios_del_poligrafista'],
                    'supplier_result_document'  => $row['informe_del_poligrafista'],
                    'result'                    => $result,
                    'result_document'           => $row['informe_de_resultado'],
                    'formats'                   => $row['formatos'],
                    'updated_at'                => $this->convertTime($row['modificado']),
                ]);

                $service->polygraphRequest()->create([
                    'type_of_test' => $row['tipo_de_prueba']
                ]);
            } catch (\Throwable $th) {
                dd([
                    "row" => $row,
                    "created" => $this->convertTime($row['fecha_de_solicitud']),
                    "fecha" => $date,
                    "updated_at" => $this->convertTime($row['modificado']),
                    "correo" => $row['correo_del_cliente'],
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
