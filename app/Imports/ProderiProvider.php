<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

use Illuminate\Support\Facades\DB;
use App\Models\ProviderModel;

class ProderiProvider implements ToCollection,WithHeadingRow, WithMultipleSheets
{
    // ================================
    // collection() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria
    // ================================
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        DB::beginTransaction();
        $estado = [
            "Activo"    => 1,
            "Inactivo"  => 0
        ];

        foreach ($collection as $row) {
            $service = explode(";#",$row['servicio']);
            foreach ($service as $key => $value) {
                if($value == "Poligrafia")
                {
                    $services['Poligrafia'] = $row['precio_poligrafia_2024'];
                }else{
                    $services['Visita domiciliaria'] = $row['precio_visita_2024'];
                }
            }

            ProviderModel::create([
                'name'      => $row['title'],
                'email'     => $row['correo'],
                'phone'     => $row['telefono'],
                'city'      => strtoupper($row['ciudad']),
                'services'  => $services,
                'arl'       => ($row['arlss']) ? "SI" : "NO",
                'status'    => $estado[ $row['estado'] ],
            ]);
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
}
