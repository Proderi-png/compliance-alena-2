<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequestModel;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\ServiceRequests;
use Illuminate\Support\Facades\Log;

class ServiceRequestController extends Controller
{

    public $Service;
    public $AdminService;

    public function __construct(ServiceRequests $Service, AdminService $AdminService)
    {
        $this->Service      =  $Service;
        $this->AdminService =  $AdminService;
    }


    public function modifyStatus(Request $request)
    {

    }

    public function modifyResult(Request $request)
    {

    }

    /**
     * Recibe la respuesta del agente IA (debida diligencia) y la almacena
     * para que el operador la revise antes de cerrar la solicitud.
     */
    public function aiResponse(Request $request, string $code): JsonResponse
    {
        $token = config('services.alena_diligence.token');

        if (empty($token) || !hash_equals($token, (string) $request->header('X-Webhook-Token'))) {
            return response()->json(['message' => 'No autorizado.'], 401);
        }

        $data = $request->validate([
            'code'                    => ['required', 'string'],
            'no_vixor'                => ['nullable'],
            'type_service'            => ['nullable', 'string'],
            'company'                 => ['nullable', 'array'],
            'concepto_final'          => ['required', 'string', 'in:FAVORABLE,REVISION,DESFAVORABLE'],
            'requiere_revision_humana' => ['nullable', 'boolean'],
            'resumen'                 => ['nullable', 'string'],
            'conclusion'              => ['nullable', 'string'],
            'sujetos'                 => ['nullable', 'array'],
            'archivos'                => ['nullable', 'array'],
            'fecha'                   => ['nullable', 'string'],
        ]);

        $serviceRequest = ServiceRequestModel::where('code', $code)->first();

        if (!$serviceRequest || $data['code'] !== $code) {
            return response()->json(['message' => 'Solicitud no encontrada.'], 404);
        }

        $serviceRequest->update([
            'ai_response'        => $data,
            'ai_response_status' => 'Pendiente',
        ]);

        Log::info('Respuesta de IA recibida para la solicitud.', ['code' => $code]);

        return response()->json(['message' => 'Respuesta recibida correctamente.'], 200);
    }

    public function createUsers($code)
    {

    }
}
