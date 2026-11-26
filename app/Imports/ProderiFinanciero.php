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


class ProderiFinanciero implements ToCollection,WithHeadingRow, WithMultipleSheets
{
    // ================================
    // collection() — LEGACY tipos de servicio: Análisis financiero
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
                    'code'                      => $row['code'],
                    'created_at'                => $this->convertTime($row['fecha_de_solicitud']),
                    'updated_at'                => $this->convertTime($row['modificado']),
                    'name_of_the_evaluated'     => $row['nombre_del_evaluado'],
                    'identification_number'     => $row['cedula'],
                    'customer_comment'          => $row['comentarios_del_cliente'],
                    'result'                    => ($row['resultado']) ? $row['resultado'] : NULL,
                    'result_document'           => ($row['informe_de_resultado']) ? $row['informe_de_resultado'] : NULL,
                    'type_service'              => 'Análisis financiero',
                    'status'                    => $statu,
                ]);

            } catch (\Throwable $th) {
                dd([
                    "code" => $row['code'],
                    "datos" => $row,
                    "fecha" => $this->convertTime($row['fecha_de_solicitud']),
                    "fecha_row" => $row['fecha_de_solicitud'],
                    "statu" => $statu,
                    "status_row" => $row['estado_de_solicitud'],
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
