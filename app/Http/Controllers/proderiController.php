<?php

namespace App\Http\Controllers;

use App\Imports\ProderiUsers;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

use App\Models\CompaniesModel;
use App\Models\ProfileModel;
use App\Models\User;
use App\Models\ProviderModel;
use App\Models\ServiceRequestModel;
use DateTime;
ini_set('memory_limit', '-1');
class proderiController extends Controller
{
    private $operador_id = "8578bb0d-c08b-4a02-b35e-28b14ebfca20";

    public function prueba()
    {
        // $this->user_create();



        $this->proderiUsers();
        return "ok";
    }

    public function proderiUsers()
    {
        Excel::import(new ProderiUsers, storage_path('app/Usuarios.xlsx'));
        return "ok";
    }

    public function user_create()
    {
        DB::beginTransaction();
        $rutaCSV = storage_path('app/user-profile-companies.csv');



        if (($handle = fopen($rutaCSV, 'r')) !== false) {
            fgetcsv($handle, 0, ';');

            $role = ["PRODERI SAS"];
            while (($datos = fgetcsv($handle, 0, ';')) !== false) {


                $companies = CompaniesModel::firstOrCreate([
                    'name' => $datos[14]
                ],
                [
                    'name'              =>$datos[14],
                    'nit'               =>$datos[15],
                    'phone'             =>$datos[16],
                    'email'             =>$datos[17],
                    'created_at'        =>$this->convertTime($datos[18]),
                    'updated_at'        =>$this->convertTime($datos[19]),
                ]);

                $rol = (in_array($datos[14], $role)) ? 'Operador' : 'Standard';
                $operador = (in_array($datos[14], $role)) ? 2 : 1;

                $user = User::create([
                    'company_id'        => $companies->id,
                    'name'              => strtoupper($this->convertText( $datos[1])),
                    'lastname'          => strtoupper($this->convertText( $datos[2])),
                    'email'             => $datos[3],
                    'password'          => $datos[5],
                    'remember_token'    => $datos[6],
                    'operador'          => $operador,
                    'created_at'        => $this->convertTime($datos[8]),
                    'updated_at'        => $this->convertTime($datos[9]),
                ])->assignRole($rol);

                $profile = ProfileModel::create([
                    'user_id' => $user->id,
                    'workstation' => strtoupper($this->convertText($datos[10])),
                    'departament' => strtoupper($this->convertText($datos[11])),
                    'mobile' => $datos[12],
                ]);

            }

            fclose($handle);
        }
        DB::commit();
        return "ok";
    }

    private function convertTime ($time)
    {
        $fechaCsv = floatval( str_replace(",",".", $time));
        return  Date::excelToDateTimeObject($fechaCsv);
    }

    private function convertText ($text)
    {
        $textoUtf8 = mb_convert_encoding($text, 'UTF-8', 'ISO-8859-1');

        if ($textoUtf8 === $text) {
            $textoUtf8 = mb_convert_encoding($text, 'UTF-8', 'Windows-1252');
        }

        return $textoUtf8;
    }

    private function filterText ($text)
    {
        return strtoupper(preg_replace("/[^a-zA-Z\sáéíóúÁÉÍÓÚñÑ0-9]/u", "",trim( $text)));
    }

}
