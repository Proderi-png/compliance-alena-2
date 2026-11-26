<?php

namespace App\Http\Controllers;

use App\Models\CompaniesModel;
use Illuminate\Http\Request;
use App\Services\ServiceRequests;
use App\Services\ConceptPdfService;
use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Auth;
use App\Models\ReadDocumentsModel as ReadDocuments;
use App\Models\User;
use App\Services\StorageService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

use Browser;

class ServiceRequestController extends Controller
{
    public $Service;
    public function __construct(ServiceRequests $Service)
    {
        $this->Service =  $Service;
    }

    /**
     * MODULO OFICIAL DE CUMPLIMIENTO / CLIENTE
     */
    public function index()
    {
        $activeCompanyId = session('active_company_id');
        $isOficial = Auth::user()->hasRole('Oficial de Cumplimiento');

        $scopeQuery = function ($query) use ($activeCompanyId, $isOficial) {
            if ($isOficial && $activeCompanyId) {
                $usersInCompany = User::whereHas('company', fn($q) => $q->where('companies.id', $activeCompanyId))->pluck('id');
                $query->whereIn('user_id', $usersInCompany);
            } elseif (!$isOficial) {
                $query->where('user_id', Auth::id());
            }
        };

        $totalRequests     = ServiceRequestModel::tap($scopeQuery)->count();
        $requestsdbi       = ServiceRequestModel::where('status', 'Intensificada')->tap($scopeQuery)->count();
        $awaitingRequests  = ServiceRequestModel::where('status', 'Pendiente')->tap($scopeQuery)->count();
        $requestsInProcess = ServiceRequestModel::whereNotIn('status', ['Pendiente', 'Rechazada', 'Intensificada', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento'])->tap($scopeQuery)->count();
        $requestsMade      = ServiceRequestModel::where('status', 'Realizado')->tap($scopeQuery)->count();
        $requestsRech      = ServiceRequestModel::where('status', 'Rechazada')->tap($scopeQuery)->count();
        $canceledRequests  = ServiceRequestModel::whereIn('status', ['Cancelada', 'Cancelada por el cliente'])->tap($scopeQuery)->count();
        $columnChartSeriesModel = 0;

        return view('module.servicerequest.index', compact('requestsdbi', 'totalRequests', 'awaitingRequests', 'requestsRech', 'requestsInProcess', 'requestsMade', 'canceledRequests', 'columnChartSeriesModel'));
    }

    public function create()
    {
        return view('module.servicerequest.create');
    }

    public function edit($id)
    {
        if (!ServiceRequests::isPending($id)) {
            return redirect()->route('ope.service-request.index')->with('success', "No se puede modificar esta solicitud.");
        }
        return view('module.servicerequest.edit', compact('id'));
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
        $assignedCompanyIds = Auth::user()?->companies()->pluck('companies.id');

        $baseQuery = fn(string $status) => ServiceRequestModel::where('status', $status)
            ->when($assignedCompanyIds?->isNotEmpty(), function ($q) use ($assignedCompanyIds) {
                $q->whereHas('user', fn($uq) => $uq->whereIn('company_id', $assignedCompanyIds));
            });

        $requestsRech     = $baseQuery('Rechazada')->count();
        $awaitingRequests = $baseQuery('Pendiente')->count();

        return view('module.operador.unattended', compact('requestsRech', 'awaitingRequests'));
    }

    public function operador_assigned()
    {
        $requestsInProcess = ServiceRequests::countwhereNotIn(['Pendiente', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento', 'Intensificada'], 'user_operador_id', Auth::user()->id);
        $requestsdbi = ServiceRequests::countStatusIn(['Intensificada'], 'user_operador_id', Auth::user()->id);
        $canceledRequests = ServiceRequests::countStatusIn(['Cancelada', 'Cancelada por el cliente'], 'user_operador_id', Auth::user()->id);
        return view('module.operador.assigned', compact('requestsInProcess', 'canceledRequests', 'requestsdbi'));
    }



    public function operador_finished()
    {
        $requestsMade = ServiceRequests::countStatusIn(['Realizado'], 'user_operador_id', Auth::user()->id);
        $canceledRequests = ServiceRequests::countStatusIn(['Cancelada', 'Cancelada por el cliente'], 'user_operador_id', Auth::user()->id);
        return view('module.operador.finished', compact('requestsMade', 'canceledRequests'));
    }


    public function setCompany($company_id)
    {
        $user = User::find(Auth::id());
        $company = CompaniesModel::findOrFail($company_id);

        if ($user->companies->contains($company)) {
            session(['active_company_id' => $company->id]);
            return redirect()->back()->with('success', 'Empresa cambiada exitosamente.');
        }

        return redirect()->back()->withErrors(['error' => 'No tienes acceso a esta empresa.']);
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
            $file = base64_decode($base64, true);

            if (!$file) {
                \Log::warning('Invalid base64 encoding in getformats', ['base64' => $base64]);
                return abort(403, 'Los parámetros están mal codificados o no se encontró archivo.');
            }

            // Verificar que el archivo no esté vacío
            if (empty(trim($file))) {
                \Log::warning('Empty file path in getformats');
                return abort(403, 'La ruta del archivo está vacía.');
            }

            return StorageService::download(["file" => $file]);
        } catch (\Throwable $th) {
            \Log::error('Error in getformats', [
                'error' => $th->getMessage(),
                'file' => $file ?? 'unknown',
                'trace' => $th->getTraceAsString()
            ]);
            return abort(403, 'Los parámetros están mal codificados o no se encontró archivo.');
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

        if (!$url?->result_document || !$url) {
            return abort(404, 'No se encontro Documento, por favor valide si la url este correcta');
        }
        $url_document = $url->result_document;

        if (isset($data['informe'])) {
            $url_array = json_decode($url->result_document, true);
            if (is_array($url_array)) {
                $url_document = $url_array[$data['informe']];
            }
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
            return StorageService::download(["file" => $url_document]);
        }
    }
    public function readDocumentsConcepts($base64)
    {
        // Obtener la información del navegador
        $ipAddress = request()->ip();
        $device = Browser::deviceType();
        $browser = Browser::browserName();

        // Decodificar string en base64
        $data = $this->getParamsBase64($base64);

        $url = ServiceRequests::urlconceptBycode($data['code']);

        if (!$url?->concept_document || !$url) {
            return abort(404, 'No se encontro Documento, por favor valide si la url este correcta');
        }
        $url_document = $url->concept_document;

        if (isset($data['informe'])) {
            $url_array = json_decode($url->concept_document, true);
            if (is_array($url_array)) {
                $url_document = $url_array[$data['informe']];
            }
        }

        ReadDocuments::create([
            'service_request_id' => $url->id,
            'ip_address' => $ipAddress,
            'browser' => $browser,
            'device' => $device,
        ]);

        if (filter_var($url->concept_document, FILTER_VALIDATE_URL) !== false) {
            return Redirect::to($url->concept_document);
        } else {
            return StorageService::download(["file" => $url_document]);
        }
    }
    // ================================
    // sendComments() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function sendComments($base64)
    {

        // // Decodificar string en base64
        $data = $this->getParamsBase64($base64);
        $serviceRequest = ServiceRequests::findResultByCode($data['code']);
        if (!$serviceRequest) {
            abort(403, 'Vinculo inexistente o expirado');
        }

        if ($data['servicio'] == "poligrafia") {
            $nombreProvider = $serviceRequest->provider_polygraphy->name;
        } else {
            $nombreProvider = $serviceRequest->provider_visit->name;
        }

        if ($data['respuesta'] == "Terminado") {
            $responseFormat = "Servicio terminado";
            $title = "Hola " . $nombreProvider . ", gracias por completar tu servicio de " . $serviceRequest->type_service . ", para finalizar envíanos el informe y tienes algun comentarios u observaciones que consideres.";
            $colorResponse = "primary";
        } else {
            $responseFormat = "Servicio cancelado";
            $title = "Hola " . $nombreProvider . ", ¿cuál es el motivo por el cual cancelas el servicio de " . $serviceRequest->type_service . "?";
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
    // ================================
    // FIN sendComments() — LEGACY
    // ================================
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

    /**
     * Descargar el PDF del concepto emitido
     *
     * @param string $base64
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function downloadConceptPdf($base64)
    {
        try {
            // Decodificar parámetros
            $data = $this->getParamsBase64($base64);

            // Obtener la solicitud de servicio
            $serviceRequest = ServiceRequests::findByCode($data['code']);

            if (!$serviceRequest || !$serviceRequest->result) {
                return abort(404, 'No se encontró la solicitud de servicio o no tiene un concepto emitido');
            }

            // Registrar la lectura del documento
            $ipAddress = request()->ip();
            $device = \Browser::deviceType();
            $browser = \Browser::browserName();

            ReadDocuments::create([
                'service_request_id' => $serviceRequest->id,
                'ip_address' => $ipAddress,
                'browser' => $browser,
                'device' => $device,
            ]);

            // Generar el PDF usando el servicio
            $pdf = ConceptPdfService::generateConceptPdf($serviceRequest);
            $fileName = ConceptPdfService::getFileName($serviceRequest);

            // Guardar en archivo temporal y descargar
            $tempPath = storage_path('app/temp/' . $fileName);

            // Crear directorio si no existe
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            // Guardar el PDF en el archivo temporal
            $pdf->save($tempPath);

            // Descargar usando download() de Laravel
            $response = response()->download($tempPath, $fileName, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
            ]);

            // Limpiar el archivo después de descargar
            $response->deleteFileAfterSend();

            return $response;

        } catch (\Throwable $th) {
            \Log::error('Error en downloadConceptPdf', [
                'message' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            return abort(500, 'Error al generar el PDF: ' . $th->getMessage());
        }
    }
}
