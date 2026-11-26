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

class ProderiVetting implements ToCollection,WithHeadingRow, WithMultipleSheets
{
    // ================================
    // collection() — LEGACY tipos de servicio: Vetting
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

                $results = [
                    ""                                          => "Sin Definir",
                    "Reacción significativa de engaño"          => "Reacción significativa de engaño",
                    "Reacciï¿½n significativa de engaï¿½o"      => "Reacción significativa de engaño",
                    "No reacción significativa de engaño"       => "No reacción significativa de engaño",
                    "No reacciï¿½n significativa de engaï¿½o"   => "No reacción significativa de engaño",
                    "No opinion"                                => "No opinion",
                    ""                                          => "Sin Definir",
                    "Favorable"                                 => "Favorable",
                    "Desfavorable"                              => "Desfavorable"
                ];

                $result = in_array($row['resultado'], array_keys($results)) ? $results[$row['resultado']] : 'Sin Defisnir';

                $status = [
                    "En proceso"                    => "En proceso",
                    "Pendiente"                     => "Pendiente",
                    "Realizada"                     => "Realizado",
                    "Cancelada"                     => "Cancelada",
                    "No se presentó"                => "No se presento",
                    "No se presentï¿½"              => "No se presento",
                    "Poligrafía agendada"           => "Poligrafia agendada",
                    "Poligrafï¿½a agendada"         => "Poligrafia agendada",
                    "Poligrafía reprogramada"       => "Poligrafia reprogramada",
                    "Poligrafï¿½a reprogramada"     => "Poligrafia reprogramada",
                    "Cancelada por el cliente"      => "Cancelada por el cliente",
                ];

                $statu = in_array($row['estado_de_solicitud'], array_keys($status)) ? $status[$row['estado_de_solicitud']] : 'Sin defsinir';

                $service = ServiceRequestModel::create([
                    'user_id'                   => $client?->id ?? null,
                    'user_operador_id'          => '9d114ce6-5c6e-4f76-98f7-87f1923ad91f',
                    'code'                      => $row['code'],
                    'created_at'                => $this->convertTime($row['fecha_de_solicitud']),
                    'type_service'              => 'Vetting',
                    'status'                    => $statu,
                    'name_of_the_evaluated'     => $row['nombre_del_evaluado'],
                    'identification_number'     => $row['cedula'],
                    'customer_comment'          => $row['comentarios_del_cliente'],
                    'operador_comment'          => $row['comentarios_de_agendadora'],
                    'result'                    => ($result) ? $result : NULL,
                    'result_document'           => ($row['informe_de_resultado']) ? $row['informe_de_resultado'] : NULL,
                    'date_end_service'          => $this->convertTime($row['fecha_de_realizado']),
                    'updated_at'                => $this->convertTime($row['modificado']),
                ]);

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
                    "statu" => $statu,
                    "status_row" => $row['estado_de_solicitud'],
                    "providerid" => $providerid,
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
