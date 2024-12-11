<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Services\ServiceRequests;
use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Auth;
use App\Models\ReadDocumentsModel as ReadDocuments;

use App\Services\StorageService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

use Browser;

class ServiceRequestController extends Controller
{
    public $Service;
    public function __construct(ServiceRequests $Service)
    {
        $this->Service =  $Service;
    }

    /**
     * MODULO CLIENTE
     */
    public function index()
    {
        $totalRequests = ServiceRequests::count();
        $awaitingRequests = ServiceRequests::countStatus('Pendiente');
        $requestsInProcess = ServiceRequests::countwhereNotIn( ['Pendiente', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento']);
        $requestsMade = ServiceRequests::countStatus('Realizado');
        $canceledRequests = ServiceRequests::countStatusIn( ['Cancelada', 'Cancelada por el cliente']);

        // $totalRequests = 0;
        // $awaitingRequests = 0;
        // $requestsInProcess = 0;
        // $requestsMade = 0;
        // $canceledRequests = 0;
        $columnChartSeriesModel = 0;

        return view('module.servicerequest.index',compact('totalRequests', 'awaitingRequests', 'requestsInProcess', 'requestsMade', 'canceledRequests', 'columnChartSeriesModel'));
    }

    public function create()
    {
        return view('module.servicerequest.create');
    }

    public function edit($id)
    {
        if(!ServiceRequests::isPending($id))
        {
            return redirect()->route('ope.service-request.index')->with('success',"No se puede modificar esta solicitud.");
        }
        return view('module.servicerequest.edit',compact('id'));
    }

    public function import()
    {
        return view('module.servicerequest.import');
    }


    /**
     * MODULO OPERADOR
     */
    public function operador_unattended()
    {
        // return ServiceRequestModel::where('status', 'Pendiente')
        // ->with('user')
        // ->get()
        // ->pluck('user.company.name','user_id');
        return view('module.operador.unattended');
    }

    public function operador_assigned()
    {
        $requestsInProcess = ServiceRequests::countwhereNotIn( ['Pendiente', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento','Intensificada'],'user_operador_id', Auth::user()->id);
        $requestsMade = ServiceRequests::countStatus('Realizado');
        $requestsdbi = ServiceRequests::countStatusIn(['Intensificada'],'user_operador_id',Auth::user()->id);
        $canceledRequests = ServiceRequests::countStatusIn( ['Cancelada', 'Cancelada por el cliente'], 'user_operador_id', Auth::user()->id);
        return view('module.operador.assigned',compact( 'requestsInProcess', 'requestsMade', 'canceledRequests','requestsdbi'));
    }



    public function operador_finished()
    {
        $requestsMade = ServiceRequests::countStatus('Realizado');
        $canceledRequests = ServiceRequests::countStatusIn( ['Cancelada', 'Cancelada por el cliente'], 'user_operador_id', Auth::user()->id);
        return view('module.operador.finished',compact('requestsMade','canceledRequests'));
    }


    /**
     * MODULO CONTABLE
     */
    public function accountant_billed()
    {
        return view('module.accountant.billed');
    }

    public function accountant_unbilled()
    {
        return view('module.accountant.unbilled');
    }

    /**
     * MODULO ADMINISTRATIVO
     */

    public function administrative_billed()
    {
        return view('module.administrative.billed');
    }

    public function administrative_unbilled()
    {
        return view('module.administrative.unbilled');
    }

    public function administrative_accounted()
    {
        return view('module.administrative.accounted');
    }



    public function getformats($base64)
    {
        try {
            $file = base64_decode($base64);
            return StorageService::download(["file" =>$file]);
        } catch (\Throwable $th) {
            return abort(403, 'Los parametros están mal codificados o no se encontro archivo.');
        }

    }

    public function readDocuments($base64)
    {
        // Obtener la información del navegador
        $ipAddress = request()->ip();
        $device = Browser::deviceType();
        $browser = Browser::browserName();

        // Decodificar string en base64
        $data = $this->getParamsBase64($base64);

        $url = ServiceRequests::urlResultBycode($data['code']);

        if(!$url?->result_document || !$url)
        {
            return abort(404, 'No se encontro Documento, por favor valide si la url este correcta');
        }

        ReadDocuments::create([
            'service_request_id' => $url->id,
            'ip_address' => $ipAddress,
            'browser' => $browser,
            'device' => $device,
        ]);

        if (filter_var($url->result_document, FILTER_VALIDATE_URL) !== false) {
            return Redirect::to($url->result_document);
        } else {
            return StorageService::download(["file" =>$url->result_document]);
        }



        return abort(404, 'No se encontro Documento, por favor valide si la url este correcta');
    }

    public function sendComments($base64)
    {

        // // Decodificar string en base64
        $data = $this->getParamsBase64($base64);
        $serviceRequest = ServiceRequests::findResultByCode($data['code']);
        if(!$serviceRequest)
        {
            abort(403, 'Vinculo inexistente o expirado');
        }

        if($data['servicio'] == "poligrafia")
        {
            $nombreProvider = $serviceRequest->provider_polygraphy->name;
        } else {
            $nombreProvider = $serviceRequest->provider_visit->name;
        }

        if ($data['respuesta'] == "Terminado") {
            $responseFormat = "Servicio terminado";
            $title = "Hola ".$nombreProvider.", gracias por completar tu servicio de ".$serviceRequest->type_service.", para finalizar envíanos el informe y tienes algun comentarios u observaciones que consideres.";
            $colorResponse = "primary";
        } else {
            $responseFormat = "Servicio cancelado";
            $title = "Hola ".$nombreProvider.", ¿cuál es el motivo por el cual cancelas el servicio de ".$serviceRequest->type_service."?";
            $colorResponse = "warning";
        }

        // Renderizar a la vista
        return view('module.servicerequest.send-comment')->with([
            'response' => $responseFormat,
            'colorResponse' => $colorResponse,
            'title' => $title,
            'nameProvider' => $nombreProvider,
            'respond' => $data['respuesta'],
            'service' => $data['servicio'],
            'code' => $serviceRequest->code,
        ]);
    }

    public function getParamsBase64($dataBase64)
    {
        // Decodificar base64
        $data = base64_decode($dataBase64);
        $arrayData = [];

        try {
            // Obtener cada variable
            foreach (explode('&', $data) as $chunk) {
                $param = explode("=", $chunk);

                // Crear array con cada variable
                if ($param) {
                    $arrayData[$param[0]] = $param[1];
                    // $arrayData[urldecode($param[0])] = urldecode($param[1]);
                }
            }
        } catch (\Throwable $th) {
            return abort(403, 'Los parametros están mal codificados.');
        }

        return $arrayData;
    }
}
