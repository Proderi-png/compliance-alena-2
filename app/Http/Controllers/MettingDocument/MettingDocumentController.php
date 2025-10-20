<?php

namespace App\Http\Controllers\MettingDocument;

use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use App\Http\Controllers\Controller;
use DeviceDetector\DeviceDetector;
use DeviceDetector\Parser\Client\Browser;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;


class MettingDocumentController extends Controller
{
    // Propiedades del navegador
    private $ipAddress = null;
    private $browser = null;
    private $device = null;

    private $mettingDocumentCode;
    private $email;
    private $approved;
    private $approval_date;

    private $response = null;
    private $colorResponse = null;
    private $data = [];

    private MettingDocument $mettingDocument;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->view('metting-document.index');
    }
    public function create()
    {
        return view('metting-document.create');
    }

    public function show($code)
    {
        $mettingDocument = MettingDocument::where('code', $code)->first();

        if (!$mettingDocument) {
            abort(404, 'Acta de reunión no encontrada.');
        }

        return view('metting-document.show', compact('mettingDocument'));
    }

    public function edit($code)
    {
        $mettingDocument = MettingDocument::where('code', $code)->first();

        if (!$mettingDocument) {
            abort(404, 'Acta de reunión no encontrada.');
        }

        return view('metting-document.edit', compact('mettingDocument'));
    }
    /**
     * Procesar una firma digital
     *
     * @param  string $dataBase64
     * @return \Illuminate\Http\Response
     */
    public function processSignature($dataBase64)
    {
        // Detectar si el usuario es un bot
        $userAgent = request()->header('User-Agent');
        $dd = new DeviceDetector($userAgent);
        $dd->parse();

        if ($dd->isBot()) {
            abort(403, 'Los bots están prohibidos en esta página!');
        }

        // Obtener información del navegador y dispositivo
        $this->ipAddress = request()->ip();
        $this->device = $dd->getDeviceName() ?? 'Unknown device';
        $this->browser = $dd->getClient('name') ?? 'Unknown browser';

        // Obtener fecha actual
        $this->approval_date = date('Y-m-d H:i:s');

        // Decodificar string en base64
        $data = $this->getParamsBase64($dataBase64);

        // Validamos que existan esas propiedades en el array
        $this->mettingDocumentCode = $data['id_db'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->approved = $data['approved'] ?? null;

        // Si alguna variable tiene como valor null, hacer un response con el error
        if ($this->mettingDocumentCode == null || $this->email == null || $this->approved == null) {
            abort(403, 'Datos incompletos, hacen falta parametros.');
        }

        // Consultas a la BD, para encontrar el acta y el id del asistente.
        try {
            $mettingDocument = MettingDocument::where('code', $this->mettingDocumentCode)->first();
            $this->mettingDocument = $mettingDocument;

            $assistantId = Assistant::where('email', $this->email, ['id'])->first(['id']);
        } catch (\Throwable $th) {
            abort(403, 'Error al consultar la base de datos, intentelo de nuevo.');
        }

        // Validar si el usuario ya respondió
        // $alreadyAnswered = $mettingDocument->assistants()->where('assistant_id', $assistantId->id)->first()->pivot->approved;
        // if ($alreadyAnswered !== null) {
        //     return abort(403, 'Está solicitud ya fue respondida, por lo tanto el token expiró.');
        // }

        // Validar si el participante aceptó o rechazó
        if ($this->approved == 'true') {
            try {
                // Actualizar los campos de la tabla pivot
                $mettingDocument->assistants()->updateExistingPivot($assistantId, [
                    'approved' => 1,
                    'ip_address' => $this->ipAddress,
                    'browser' => $this->browser,
                    'device' => $this->device,
                    'approval_date' => $this->approval_date
                ]);

                // Modificar las propiedades
                $this->response = 'Acta de reunión aprobada';
                $this->colorResponse = 'success';
            } catch (\Throwable $th) {
                abort(403, 'Error al insertar registros, intentelo de nuevo.');
            }
        } else if ($this->approved == 'false') {
            try {
                // Actualizar los campos de la tabla pivot
                $mettingDocument->assistants()->updateExistingPivot($assistantId, [
                    'approved' => 0,
                    'ip_address' => $this->ipAddress,
                    'browser' => $this->browser,
                    'device' => $this->device,
                    'approval_date' => $this->approval_date
                ]);
                // Modificar las propiedades
                $this->response = 'Acta de reunión rechazada';
                $this->colorResponse = 'danger';
            } catch (\Throwable $th) {
                abort(403, 'Error al insertar registros, intentelo de nuevo.');
            }
        } else {
            abort(403, 'Hubo un error al aceptar o rechazar la solicitud.');
        }

        // Verificar el estado del acta según las firmas
        $totalAssistants = $mettingDocument->assistants()->count();
        $signedCount = $mettingDocument->assistants()
            ->wherePivotNotNull('approved')
            ->count();

        if ($signedCount === 0) {
            // Ningún asistente ha firmado
            $mettingDocument->status_id = 1;
        } elseif ($signedCount < $totalAssistants) {
            // Faltan asistentes por firmar
            $mettingDocument->status_id = 2;
        } elseif ($signedCount === $totalAssistants) {
            // Todos los asistentes han firmado
            $mettingDocument->status_id = 3;
        }

        $mettingDocument->save();

        // Enviar mensaje a la session
        session()->flash('alert', 'Esta página hace uso de la información de su navegador para llevar a cabo la firma digital.');

        // Hacer la petición a Power Automate
        $this->httpRequest();

        // TODO: revisar el estado del acta de reunion
        // $this->updateStatus();


        // Renderizar a la vista
        return view('metting-document.signature')->with([
            'response' => $this->response,
            'colorResponse' => $this->colorResponse,
            'mettingDocument' => $mettingDocument,
            'assistantId' => $assistantId,
            'email' => $this->email,
            'id_db' => $this->mettingDocumentCode,
            'approved' => $this->approved,
            'ip_address' => $this->ipAddress,
            'browser' => $this->browser,
            'device' => $this->device
        ]);
    }

    private function updateStatus()
    {
        $array = [];
        $mettingDocument = MettingDocument::with('assistants')->where('id', '=', $this->mettingDocument->id)->first();
        dd($mettingDocument);
        foreach ($mettingDocument as $key => $value) {
            dd($value);
            array_push($array, $value);
        }
        dd($array);
        // dd($mettingDocument->assistants_count);
    }

    public function httpRequest()
    {
        // Enviar peticion http
        $dataForRequest = [
            'id_db' => $this->mettingDocumentCode,
            'email' => $this->email,
            'approved' => $this->approved,
            'ip_address' => $this->ipAddress,
            'browser' => $this->browser,
            'device' => $this->device,
            'comment' => '',
            'date' => $this->approval_date,
        ];

        // Enviar solicitud http a Power Automate
        $response = Http::post(
            // 'https://prod-13.brazilsouth.logic.azure.com:443/workflows/6f6129a41545419482fdfa9b90459f11/triggers/manual/paths/invoke?api-version=2016-06-01&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=btZ5_95BvrjFp4VEvEsR3thCOPADqymqaOeCxPJGIjo',
            'https://defaulta705b4b9a7ce407a8a7e6458eb5dd4.16.environment.api.powerplatform.com:443/powerautomate/automations/direct/workflows/6f6129a41545419482fdfa9b90459f11/triggers/manual/paths/invoke?api-version=1&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=ybeefF0kls9ueiItDj3Xf7gPfWMLJbOfWSxSECMNaPI',
            $dataForRequest
        );
    }


    /**
     * Decodifica un string en base64, luego obtiene cada variable separada por el signo "&" y retorna un array con los datos.
     * @param string $dataBase64
     * @return array
     */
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
            abort(403, 'Los parametros están mal codificados.');
        }

        return $arrayData;
    }

    public function resendPA($code)
    {
        try {
            $mettingDocument = MettingDocument::where('code', $code)->first();
            $this->mettingDocument = $mettingDocument;
            $this->httpRequestPA();
            return response()->json(['message' => 'Solicitud enviada correctamente', 'data' => $this->data], 200);
        } catch (\Throwable $th) {
            abort(403, 'Error al consultar la base de datos, intentelo de nuevo, error: ' . $th->getMessage());
        }
    }

    public function httpRequestPA()
    {
        $data = [
            'id_db' => $this->mettingDocument->code,
            'metting' => $this->mettingDocument->name,
            'customer' => $this->mettingDocument->company->name,
            'identificacion' => [
                'date' => $this->mettingDocument->date,
                'date_start' => $this->mettingDocument->date_start,
                'date_end' => $this->mettingDocument->date_end,
                'modality' => $this->mettingDocument->modality
            ],
            'attendance' => $this->mettingDocument->assistants->map(function ($assistant) {
                return [
                    'id' => $assistant->id,
                    'fullname' => $assistant->fullname,
                    'position' => $assistant->position,
                    'email' => $assistant->email,
                    'type' => $assistant->pivot->type,
                ];
            }),
            'objective' => $this->mettingDocument->objective,
            'work_schedule' => $this->mettingDocument->work_schedule,
            'performed_activities' => $this->mettingDocument->performed_activities,
            'conclusions_and_commitments' => $this->mettingDocument->conclusions_and_commitments,
        ];
        $this->data = $data;

        // Solicitud http a Power Automate
        $response = Http::post(
            'https://defaulta705b4b9a7ce407a8a7e6458eb5dd4.16.environment.api.powerplatform.com:443/powerautomate/automations/direct/workflows/1628b706559e452a9059d779eda47123/triggers/manual/paths/invoke?api-version=1&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=IXa8FaXosAUEMHRGiS3He_V5bermydwwUrylDUx5Dic',
            $data
        );
    }

    public function testfirmas($code)
    {
        // Verificar el estado del acta según las firmas
        $mettingDocument = MettingDocument::where('code', $code)->first();
        $totalAssistants = $mettingDocument->assistants()->count();
        $signedCount = $mettingDocument->assistants()
            ->wherePivotNotNull('approved')
            ->count();

        if ($signedCount === 0) {
            // Ningún asistente ha firmado
            $mettingDocument->status_id = 1;
        } elseif ($signedCount < $totalAssistants) {
            // Faltan asistentes por firmar
            $mettingDocument->status_id = 2;
        } elseif ($signedCount === $totalAssistants) {
            // Todos los asistentes han firmado
            $mettingDocument->status_id = 3;
        }


        $mettingDocument->save();
        return redirect()->back()->with('success', 'Estado del acta actualizado correctamente.');
    }
}
