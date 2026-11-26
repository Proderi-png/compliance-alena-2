<?php

namespace App\Http\Controllers;

use App\Imports\ProderiConfiabilidad;
use App\Imports\ProderiFinanciero;
use App\Imports\ProderiInvestigaciones;
use App\Imports\ProderiPoligrafia;
use App\Imports\ProderiProvider;
use App\Imports\ProderiSeguridad;
use App\Imports\ProderiUsers;
use App\Imports\ProderiVetting;
use App\Imports\ProderiVisita;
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
        // $this->provider_create();
        // $this->user_create();
        // $this->poligrafia_create();
        // $this->investigaciones_create();
        // $this->financieros_create();
        // $this->vetting_create();
        // $this->domiciliaria_create();



        $this->proderiProvider();
        $this->proderiUsers();
        // $this->proderiPoligrafia();
        // $this->proderiInvestigaciones();
        // $this->proderiFinancieros();
        // $this->proderiVetting();
        // $this->proderiVisita();
        // $this->proderiSeguridad();
        // $this->proderiConfiabilidad();
        return "ok";
    }

    public function proderiProvider()
    {
        Excel::import(new ProderiProvider, storage_path('app/proveedores.xlsx'));
        return "ok";
    }

    public function proderiUsers()
    {
        Excel::import(new ProderiUsers, storage_path('app/Usuarios.xlsx'));
        return "ok";
    }

    // ================================
    // proderiPoligrafia() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function proderiPoligrafia()
    {
        Excel::import(new ProderiPoligrafia,storage_path('app/poligrafia.xlsx'));
        return "ok";
    // ================================
    // FIN proderiPoligrafia() — LEGACY
    // ================================
    }

    // ================================
    // proderiInvestigaciones() — LEGACY tipo de servicio: Investigaciones
    // ================================
    public function proderiInvestigaciones()
    {
        Excel::import(new ProderiInvestigaciones,storage_path('app/investigaciones.xlsx'));
        return "ok";
    }
    // ================================
    // FIN proderiInvestigaciones() — LEGACY
    // ================================

    // ================================
    // proderiFinancieros() — LEGACY tipo de servicio: Análisis financiero
    // ================================
    public function proderiFinancieros()
    {
        Excel::import(new ProderiFinanciero, storage_path('app/financiero.xlsx'));
        return 'ok';
    }
    // ================================
    // FIN proderiFinancieros() — LEGACY
    // ================================

    // ================================
    // proderiVetting() — LEGACY tipo de servicio: Vetting
    // ================================
    public function proderiVetting()
    {
        Excel::import(new ProderiVetting, storage_path('app/vetting.xlsx'));
        return 'ok';
    }
    // ================================
    // FIN proderiVetting() — LEGACY
    // ================================

    // ================================
    // proderiVisita() — LEGACY tipo de servicio: Visita domiciliaria
    // ================================
    public function proderiVisita()
    {
        Excel::import(new ProderiVisita, storage_path('app/visita.xlsx'));
        return 'ok';
    }
    // ================================
    // FIN proderiVisita() — LEGACY
    // ================================

    // ================================
    // proderiSeguridad() — LEGACY tipo de servicio: Estudio de seguridad
    // ================================
    public function proderiSeguridad()
    {
        Excel::import(new ProderiSeguridad, storage_path('app/seguridad.xlsx'));
        return 'ok';
    }
    // ================================
    // FIN proderiSeguridad() — LEGACY
    // ================================

    // ================================
    // proderiConfiabilidad() — LEGACY tipo de servicio: Estudio de confiabilidad
    // ================================
    public function proderiConfiabilidad()
    {
        Excel::import(new ProderiConfiabilidad, storage_path('app/confiabilidad.xlsx'));
        return 'ok';
    }
    // ================================
    // FIN proderiConfiabilidad() — LEGACY
    // ================================

    // ================================
    // provider_create() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria
    // ================================
    public function provider_create()
    {
        DB::beginTransaction();
        $rutaCSV = storage_path('app/provider.csv');
        $estado = [
            "Activo" => 1,
            "Inactivo" => 0
        ];
        $arl = [
            "VERDADERO" => "SI",
            "False" => "NO"
        ];


        if (($handle = fopen($rutaCSV, 'r')) !== false) {
            fgetcsv($handle, 0, ';');

            while (($datos = fgetcsv($handle, 0, ';')) !== false) {

                $arrayservice = json_decode($datos[4],true);
                $services = null;
                foreach ($arrayservice as $item) {
                    if($item == "Poligrafia")
                    {
                        $services['Poligrafia'] = preg_replace("/[^0-9]/", "",$datos[9]) ?? 0;
                    }else{
                        $services['Visita domiciliaria'] = preg_replace("/[^0-9]/", "",$datos[8]) ?? 0;
                    }
                }

                ProviderModel::create([
                    'name'      => strtoupper(preg_replace("/[^a-zA-Z\sáéíóúÁÉÍÓÚñÑ0-9]/u", "",$datos[0])),
                    'email'     => $datos[1],
                    'phone'     => $datos[2],
                    'city'      => strtoupper($datos[3]),
                    'services'  => $services,
                    'arl'       => $arl[ $datos[10] ],
                    'status'    => $estado[ $datos[5] ],
                ]);
            }

            fclose($handle);
        }
        DB::commit();
        return "ok";
    // ================================
    // FIN provider_create() — LEGACY
    // ================================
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

    // ================================
    // poligrafia_create() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function poligrafia_create()
    {
        DB::beginTransaction();
        $rutaCSV = storage_path('app/poligrafia.csv');



        if (($handle = fopen($rutaCSV, 'r')) !== false) {
            fgetcsv($handle, 0, ';');

            while (($datos = fgetcsv($handle, 0, ';')) !== false) {
                // dd($datos);

                try {
                    $client = User::select('id',"name")->where('email', $datos[22])->first();
                    $providerid = NULL;
                    $date = NULL;
                    $provider = ProviderModel::select('id','name')->where('name',$this->filterText($datos[8]))->first();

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

                    $result = in_array($this->convertText($datos[19]), array_keys($results)) ? $results[$this->convertText($datos[19])] : 'Sin Desfinir';

                    if($datos[2])
                    {
                        $date = $this->convertTime($datos[2]);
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

                    $statu = in_array($this->convertText($datos[4]), array_keys($status)) ? $status[$this->convertText($datos[4])] : 'Sin dssefinir';

                    $service = ServiceRequestModel::create([
                        'user_id'                   => $client?->id ?? null,
                        'user_operador_id'          => $this->operador_id,
                        'provider_polygraphy_id'               => $providerid,
                        'code'                      => $datos[0],
                        'created_at'                => $this->convertTime($datos[1]),
                        'date_of_polygraphy'        => $date,
                        'type_service'              => 'Poligrafia',
                        'status'                    => $statu,
                        'name_of_the_evaluated'     => $this->convertText($datos[7]),
                        'city'                      => $this->convertText($datos[9]),
                        'phone_1'                   => $datos[10],
                        'identification_number'     => $datos[11],
                        'workstation'               => $this->convertText($datos[12]),
                        'address'                   => $this->convertText($datos[13]),
                        'phone_2'                   => $datos[14],
                        'customer_comment'          => $this->convertText($datos[15]),
                        'operador_comment'          => $this->convertText($datos[16]),
                        'supplier_comment'          => $this->convertText($datos[17]),
                        'supplier_result_document'  => $datos[18],
                        'result'                    => $result,
                        'result_document'           => $datos[20],
                        'formats'                   => $datos[21],
                        'updated_at'                => $this->convertTime($datos[23]),
                    ]);

                    $service->polygraphRequest()->create([
                        'type_of_test' => $datos[6]
                    ]);
                } catch (\Throwable $th) {
                    dd([
                        "code" => $datos[0],
                        "datos" => $datos,
                        "fecha" => $date,
                        "statu" => $statu,
                        "status_row" => $this->convertText($datos[4]),
                        "providerid" => $providerid,
                        "result" => $result,
                        "results" => $this->convertText($datos[19]),
                        "error" => $th->getMessage()
                    ]);
                }



            }

            fclose($handle);
        }
        DB::commit();
        return "ok";
    // ================================
    // FIN poligrafia_create() — LEGACY
    // ================================
    }


    // ================================
    // investigaciones_create() — LEGACY tipos de servicio: Investigaciones
    // ================================
    public function investigaciones_create()
    {
        DB::beginTransaction();
        $rutaCSV = storage_path('app/investigaciones.csv');

        if (($handle = fopen($rutaCSV, 'r')) !== false) {
            fgetcsv($handle, 0, ',');

            while (($datos = fgetcsv($handle, 0, ',')) !== false) {
                // dd($datos);
                try {
                    $client = User::select('id',"name")->where('email', $datos[18])->first();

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

                    $statu = in_array($this->convertText($datos[11]), array_keys($status)) ? $status[$this->convertText($datos[11])] : 'Sin definir';

                    $service = ServiceRequestModel::create([
                        'user_id'                   => $client?->id ?? null,
                        'user_operador_id'          => $this->operador_id,
                        'code'                      => $datos[0],
                        'created_at'                => DateTime::createFromFormat("d/m/Y H:i",$datos[2]),
                        'name_of_the_evaluated'     => $this->convertText($datos[3]),
                        'identification_number'     => $datos[4],
                        'workstation'               => $this->convertText($datos[5]),
                        'phone_1'                   => $datos[6],
                        'city'                      => $this->convertText($datos[9]),
                        'address'                   => $this->convertText($datos[8]),
                        'type_service'              => 'Investigaciones',
                        'status'                    => $statu,
                    ]);

                } catch (\Throwable $th) {
                    dd([
                        "code" => $datos[0],
                        "datos" => $datos,
                        "fecha" => $this->convertTime($datos[2]),
                        "fecha_row" => $datos[2],
                        "statu" => $statu,
                        "status_row" => $this->convertText($datos[11]),
                        "error" => $th->getMessage()
                    ]);
                }
            }

            fclose($handle);
        }
        DB::commit();
        return "ok";
    // ================================
    // FIN investigaciones_create() — LEGACY
    // ================================
    }

    // ================================
    // financieros_create() — LEGACY tipos de servicio: Análisis financiero
    // ================================
    public function financieros_create()
    {
        DB::beginTransaction();
        $rutaCSV = storage_path('app/financieros.csv');

        if (($handle = fopen($rutaCSV, 'r')) !== false) {
            fgetcsv($handle, 0, ',');

            while (($datos = fgetcsv($handle, 0, ',')) !== false) {
                // dd($datos);
                try {
                    $client = User::select('id',"name")->where('email', $datos[10])->first();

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

                    $statu = in_array($this->convertText($datos[6]), array_keys($status)) ? $status[$this->convertText($datos[6])] : 'Sin definir';

                    $service = ServiceRequestModel::create([
                        'user_id'                   => $client?->id ?? null,
                        'user_operador_id'          => $this->operador_id,
                        'code'                      => $datos[0],
                        'created_at'                => DateTime::createFromFormat("d/m/Y H:i",$datos[2]),
                        'updated_at'                => DateTime::createFromFormat("d/m/Y H:i",$datos[11]),
                        'name_of_the_evaluated'     => $this->convertText($datos[3]),
                        'identification_number'     => $datos[4],
                        'customer_comment'          => $this->convertText($datos[5]),
                        'result'                    => ($datos[8]) ? $datos[8] : NULL,
                        'result_document'           => ($datos[9]) ? $datos[9] : NULL,
                        'type_service'              => 'Análisis financiero',
                        'status'                    => $statu,
                    ]);

                } catch (\Throwable $th) {
                    dd([
                        "code" => $datos[0],
                        "datos" => $datos,
                        "fecha" => $this->convertTime($datos[2]),
                        "fecha_row" => $datos[2],
                        "statu" => $statu,
                        "status_row" => $this->convertText($datos[6]),
                        "error" => $th->getMessage()
                    ]);
                }
            }

            fclose($handle);
        }
        DB::commit();
        return "ok";
    // ================================
    // FIN financieros_create() — LEGACY
    // ================================
    }

    // ================================
    // vetting_create() — LEGACY tipos de servicio: Vetting
    // ================================
    public function vetting_create()
    {
        DB::beginTransaction();
        $rutaCSV = storage_path('app/vetting.csv');



        if (($handle = fopen($rutaCSV, 'r')) !== false) {
            fgetcsv($handle, 0, ';');

            while (($datos = fgetcsv($handle, 0, ';')) !== false) {
                // dd($datos);

                try {
                    $client = User::select('id',"name")->where('email', $datos[10])->first();
                    $providerid = NULL;
                    $date = NULL;

                    $results = [
                        ""                                          => "Sin Definir",
                        "Reacción significativa de engaño"          => "Reacción significativa de engaño",
                        "Reacciï¿½n significativa de engaï¿½o"      => "Reacción significativa de engaño",
                        "No reacción significativa de engaño"       => "No reacción significativa de engaño",
                        "No reacciï¿½n significativa de engaï¿½o"   => "No reacción significativa de engaño",
                        "No opinion"                                => "No opinion"
                    ];

                    $result = in_array($this->convertText($datos[8]), array_keys($results)) ? $results[$this->convertText($datos[8])] : 'Sin Definir';

                    if($datos[1])
                    {
                        $date = $this->convertTime($datos[1]);
                    }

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

                    $statu = in_array($this->convertText($datos[2]), array_keys($status)) ? $status[$this->convertText($datos[2])] : 'Sin Definir';

                    $service = ServiceRequestModel::create([
                        'user_id'                   => $client?->id ?? null,
                        'user_operador_id'          => $this->operador_id,
                        'code'                      => $datos[0],
                        'created_at'                => $this->convertTime($datos[1]),
                        'type_service'              => 'Vetting',
                        'status'                    => $statu,
                        'name_of_the_evaluated'     => $this->convertText($datos[4]),
                        'identification_number'     => $datos[5],
                        'customer_comment'          => $this->convertText($datos[6]),
                        'operador_comment'          => $this->convertText($datos[11]),
                        'result'                    => ($result) ? $result : NULL,
                        'result_document'           => ($datos[9]) ? $datos[9] : NULL,
                        'updated_at'                => $this->convertTime($datos[12]),
                    ]);

                    $service->vettingRequest()->create([
                        'cost_center' => $datos[7]
                    ]);
                } catch (\Throwable $th) {
                    dd([
                        "code" => $datos[0],
                        "datos" => $datos,
                        "fecha" => $date,
                        "statu" => $statu,
                        "status_row" => $this->convertText($datos[4]),
                        "providerid" => $providerid,
                        "result" => $result,
                        "results" => $this->convertText($datos[9]),
                        "error" => $th->getMessage()
                    ]);
                }



            }

            fclose($handle);
        }
        DB::commit();
        return "ok";
    // ================================
    // FIN vetting_create() — LEGACY
    // ================================
    }

    // ================================
    // domiciliaria_create() — LEGACY tipos de servicio: Visita domiciliaria
    // ================================
    public function domiciliaria_create()
    {
        DB::beginTransaction();
        $rutaCSV = storage_path('app/domiciliaria.csv');

        if (($handle = fopen($rutaCSV, 'r')) !== false) {
            fgetcsv($handle, 0, ';');

            while (($datos = fgetcsv($handle, 0, ';')) !== false) {
                // dd($datos);

                try {
                    $client = User::select('id',"name")->where('email', $datos[16])->first();
                    $providerid = NULL;
                    $date = null;
                    $provider = ProviderModel::select('id','name')->where('name',$this->filterText($datos[7]))->first();

                    if($provider != null AND $provider != "")
                    {
                        $providerid = $provider->id;
                    }
                    $results = [
                        ""              => "Sin Definir",
                        "Favorable"     => "Favorable",
                        "Desfavorable"   => "Desfavorable"
                    ];

                    $result = in_array($this->convertText($datos[19]), array_keys($results)) ? $results[$this->convertText($datos[19])] : NULL;

                    if($datos[2])
                    {
                        $date = $this->convertTime($datos[2]);
                    }

                    $status = [
                        "Pendiente"                     => "Pendiente",
                        "Realizada"                     => "Realizado",
                        "Cancelada"                     => "Cancelada",
                        "No se presentó"                => "No se presento",
                        "No se presentï¿½"              => "No se presento",
                        "Cancelada por el cliente"      => "Cancelada por el cliente",
                        "Visita domiciliaria agendada"  => "Visita domiciliaria agendada",
                    ];

                    $statu = in_array($this->convertText($datos[4]), array_keys($status)) ? $status[$this->convertText($datos[4])] : 'Sin dssefinir';

                    $data = [
                        'user_id'                   => $client?->id ?? null,
                        'user_operador_id'          => $this->operador_id,
                        'code'                      => $datos[0],
                        'created_at'                => $this->convertTime($datos[1]),
                        'type_service'              => 'Visita domiciliaria',
                        'status'                    => $statu,
                        'name_of_the_evaluated'     => $this->convertText($datos[6]),
                        'city'                      => $this->convertText($datos[8]),
                        'identification_number'     => $datos[9],
                        'workstation'               => $this->convertText($datos[10]),
                        'phone_1'                   => $datos[11],
                        'address'                   => $this->convertText($datos[12]),
                        'phone_2'                   => $datos[13],
                        'customer_comment'          => $this->convertText($datos[14]),
                        'operador_comment'          => $this->convertText($datos[15]),
                        'supplier_comment'          => $this->convertText($datos[17]),
                        'supplier_result_document'  => $datos[18],
                        'result'                    => $result,
                        'updated_at'                => $this->convertTime($datos[21]),
                    ];

                    if($date != "" AND $date != null)
                        $data['date_of_visit']      =  $date;
                    if($providerid != "" AND $providerid != null)
                        $data['provider_visit_id']  = $providerid;
                    if($datos[20] != "" AND $datos[20] != null)
                        $data['result_document']    = $datos[20];

                    $service = ServiceRequestModel::create($data);


                } catch (\Throwable $th) {
                    dd([
                        "code" => $datos[0],
                        "datos" => $datos,
                        "fecha" => $date,
                        "statu" => $statu,
                        "status_row" => $this->convertText($datos[4]),
                        "providerid" => $providerid,
                        "provider_id" => $datos[7],
                        "result" => $result,
                        "results" => $this->convertText($datos[19]),
                        "error" => $th->getMessage()
                    ]);
                }



            }

            fclose($handle);
        }
        DB::commit();
        return "ok";
    // ================================
    // FIN domiciliaria_create() — LEGACY
    // ================================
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
