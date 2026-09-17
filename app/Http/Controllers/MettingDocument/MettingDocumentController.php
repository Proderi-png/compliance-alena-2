<?php

namespace App\Http\Controllers\MettingDocument;

use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use App\Http\Controllers\Controller;
use App\Jobs\SendMettingDocumentSignatureEmail;
use App\Jobs\SendSignedMettingDocumentPDF;
use App\Jobs\DeleteSignedMettingDocumentPDF;
use Illuminate\Support\Facades\Bus;
use Barryvdh\DomPDF\Facade\Pdf;
use DeviceDetector\DeviceDetector;
use DeviceDetector\Parser\Client\Browser;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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
        $mettingDocument = MettingDocument::with('evidences')->where('code', $code)->first();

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

        // ============================================================
        // SISTEMA ANTIGUO CON POWER AUTOMATE (COMENTADO)
        // ============================================================
        // // Hacer la petición a Power Automate
        // $this->httpRequest();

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

    // ============================================================
    // MÉTODOS DE POWER AUTOMATE (COMENTADOS - YA NO SE USAN)
    // ============================================================

    // public function httpRequest()
    // {
    //     // Enviar peticion http
    //     $dataForRequest = [
    //         'id_db' => $this->mettingDocumentCode,
    //         'email' => $this->email,
    //         'approved' => $this->approved,
    //         'ip_address' => $this->ipAddress,
    //         'browser' => $this->browser,
    //         'device' => $this->device,
    //         'comment' => '',
    //         'date' => $this->approval_date,
    //     ];

    //     // Enviar solicitud http a Power Automate
    //     $response = Http::post(
    //         'https://defaulta705b4b9a7ce407a8a7e6458eb5dd4.16.environment.api.powerplatform.com:443/powerautomate/automations/direct/workflows/6f6129a41545419482fdfa9b90459f11/triggers/manual/paths/invoke?api-version=1&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=ybeefF0kls9ueiItDj3Xf7gPfWMLJbOfWSxSECMNaPI',
    //         $dataForRequest
    //     );
    // }

    // public function resendPA($code)
    // {
    //     try {
    //         $mettingDocument = MettingDocument::where('code', $code)->first();
    //         $this->mettingDocument = $mettingDocument;
    //         $this->httpRequestPA();
    //         return response()->json(['message' => 'Solicitud enviada correctamente', 'data' => $this->data], 200);
    //     } catch (\Throwable $th) {
    //         abort(403, 'Error al consultar la base de datos, intentelo de nuevo, error: ' . $th->getMessage());
    //     }
    // }

    // public function httpRequestPA()
    // {
    //     $data = [
    //         'id_db' => $this->mettingDocument->code,
    //         'metting' => $this->mettingDocument->name,
    //         'customer' => $this->mettingDocument->company->name,
    //         'identificacion' => [
    //             'date' => $this->mettingDocument->date,
    //             'date_start' => $this->mettingDocument->date_start,
    //             'date_end' => $this->mettingDocument->date_end,
    //             'modality' => $this->mettingDocument->modality
    //         ],
    //         'attendance' => $this->mettingDocument->assistants->map(function ($assistant) {
    //             return [
    //                 'id' => $assistant->id,
    //                 'fullname' => $assistant->fullname,
    //                 'position' => $assistant->position,
    //                 'email' => $assistant->email,
    //                 'type' => $assistant->pivot->type,
    //             ];
    //         }),
    //         'objective' => $this->mettingDocument->objective,
    //         'work_schedule' => $this->mettingDocument->work_schedule,
    //         'performed_activities' => $this->mettingDocument->performed_activities,
    //         'conclusions_and_commitments' => $this->mettingDocument->conclusions_and_commitments,
    //     ];
    //     $this->data = $data;

    //     // Solicitud http a Power Automate
    //     $response = Http::post(
    //         'https://defaulta705b4b9a7ce407a8a7e6458eb5dd4.16.environment.api.powerplatform.com:443/powerautomate/automations/direct/workflows/1628b706559e452a9059d779eda47123/triggers/manual/paths/invoke?api-version=1&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=IXa8FaXosAUEMHRGiS3He_V5bermydwwUrylDUx5Dic',
    //         $data
    //     );
    // }

    /**
     * Decodifica un string en base64, luego obtiene cada variable separada por el signo "&" y retorna un array con los datos.
     * @param string $dataBase64
     * @return array
     *
     * NOTA: Este método se mantiene activo para compatibilidad con el sistema antiguo de firmas (processSignature)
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

    /**
     * Enviar correos de firma a todos los asistentes de un acta
     *
     * @param  string $code
     * @return \Illuminate\Http\Response
     */
    public function sendSignatureEmails($code)
    {
        try {
            $mettingDocument = MettingDocument::where('code', $code)->first();

            if (!$mettingDocument) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acta de reunión no encontrada.'
                ], 404);
            }

            // Obtener todos los asistentes
            $assistants = $mettingDocument->assistants;

            if ($assistants->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay asistentes registrados para este acta.'
                ], 400);
            }

            $emailsSent = 0;
            $fromEmail = auth()->user()->hasRole('acoficum')
                ? 'notificacion@notificaciones.acoficum.org'
                : 'noreply@notificaciones.compliance.proderi.com';

            // Enviar correo a cada asistente
            foreach ($assistants as $assistant) {
                // Solo enviar si tiene email
                if ($assistant->email) {
                    SendMettingDocumentSignatureEmail::dispatch($mettingDocument, $assistant, $fromEmail);
                    $emailsSent++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Se han enviado {$emailsSent} correos de firma electrónica.",
                'emails_sent' => $emailsSent,
                'total_assistants' => $assistants->count()
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al enviar correos: ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Reenviar correos de recordatorio SOLO a asistentes que NO han firmado
     */
    public function resendPendingSignatures($code)
    {
        try {
            $mettingDocument = MettingDocument::where('code', $code)->first();

            if (!$mettingDocument) {
                return redirect()->back()->with('error', 'Acta de reunión no encontrada.');
            }

            // Filtrar solo asistentes que NO han firmado (approved is null o approved = 0)
            $pendingAssistants = $mettingDocument->assistants->filter(function ($assistant) {
                return is_null($assistant->pivot->approved) || $assistant->pivot->approved == 0;
            });

            if ($pendingAssistants->isEmpty()) {
                return redirect()->back()->with('info', 'No hay asistentes pendientes de firma. Todos ya han firmado.');
            }

            $emailsSent = 0;
            $fromEmail = auth()->user()->hasRole('acoficum')
                ? 'notificacion@notificaciones.acoficum.org'
                : 'noreply@notificaciones.compliance.proderi.com';

            // Reenviar correo SOLO a asistentes pendientes
            foreach ($pendingAssistants as $assistant) {
                if ($assistant->email) {
                    SendMettingDocumentSignatureEmail::dispatch($mettingDocument, $assistant, $fromEmail);
                    $emailsSent++;
                }
            }

            return redirect()->back()->with('success', "Se han reenviado {$emailsSent} correos de recordatorio a los asistentes pendientes de firma.");

        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Error al reenviar correos: ' . $th->getMessage());
        }
    }

    /**
     * Procesar la firma desde el enlace del correo (nuevo sistema)
     *
     * @param  string $token
     * @return \Illuminate\Http\Response
     */
    public function processSignatureFromEmail($token)
    {
        try {
            // Decodificar el token
            $decodedToken = base64_decode($token);
            [$encryptedData, $action] = explode('|', $decodedToken);

            // Desencriptar los datos
            $data = decrypt($encryptedData);

            // Validar que el token no sea muy antiguo (por ejemplo, 30 días)
            $tokenAge = now()->timestamp - $data['timestamp'];
            if ($tokenAge > (30 * 24 * 60 * 60)) { // 30 días
                abort(403, 'Este enlace ha expirado. Por favor, solicite un nuevo correo de firma.');
            }

            // Obtener el acta y el asistente
            $mettingDocument = MettingDocument::findOrFail($data['metting_document_id']);
            $assistant = Assistant::findOrFail($data['assistant_id']);

            // Detectar si el usuario es un bot
            $userAgent = request()->header('User-Agent');
            $dd = new DeviceDetector($userAgent);
            $dd->parse();

            if ($dd->isBot()) {
                abort(403, 'Los bots están prohibidos en esta página!');
            }

            // Obtener información del navegador y dispositivo
            $ipAddress = request()->ip();
            $device = $dd->getDeviceName() ?? 'Unknown device';
            $browser = $dd->getClient('name') ?? 'Unknown browser';
            $approvalDate = now();

            // Validar la acción
            $approved = null;
            $response = '';
            $colorResponse = '';

            if ($action === 'approve') {
                $approved = 1;
                $response = 'Acta de reunión aprobada';
                $colorResponse = 'success';
            } elseif ($action === 'reject') {
                $approved = 0;
                $response = 'Acta de reunión rechazada';
                $colorResponse = 'danger';
            } else {
                abort(403, 'Acción no válida.');
            }

            // Actualizar la tabla pivot
            $mettingDocument->assistants()->updateExistingPivot($assistant->id, [
                'approved' => $approved,
                'ip_address' => $ipAddress,
                'browser' => $browser,
                'device' => $device,
                'approval_date' => $approvalDate
            ]);

            // Actualizar el estado del acta
            $this->updateMettingDocumentStatus($mettingDocument);

            // Enviar mensaje a la sesión
            session()->flash('alert', 'Esta página hace uso de la información de su navegador para llevar a cabo la firma digital.');

            // Renderizar la vista
            return view('metting-document.signature')->with([
                'response' => $response,
                'colorResponse' => $colorResponse,
                'mettingDocument' => $mettingDocument,
                'assistantId' => $assistant->id,
                'email' => $assistant->email,
                'id_db' => $mettingDocument->code,
                'approved' => $approved ? 'true' : 'false',
                'ip_address' => $ipAddress,
                'browser' => $browser,
                'device' => $device
            ]);

        } catch (\Exception $e) {
            abort(403, 'Token inválido o expirado: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar el estado del acta según las firmas
     *
     * @param  MettingDocument $mettingDocument
     * @return void
     */
    private function updateMettingDocumentStatus(MettingDocument $mettingDocument)
    {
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
    }

    /**
     * Generar PDF del acta firmada y enviar a todos los participantes
     */
    public function sendSignedActaPDF($code)
    {
        try {
            $mettingDocument = MettingDocument::with(['assistants', 'company', 'status'])->where('code', $code)->first();

            if (!$mettingDocument) {
                return redirect()->back()->with('error', 'Acta de reunión no encontrada.');
            }

            // Verificar que el acta esté completada
            if ($mettingDocument->status_id != 3) {
                return redirect()->back()->with('error', 'El acta debe estar completada (con todas las firmas) para poder enviar el PDF.');
            }

            // Generar el PDF
            $pdf = Pdf::loadView('pdf.metting-document-signed', [
                'mettingDocument' => $mettingDocument,
                'isAcoficum' => auth()->user()->hasRole('acoficum'),
            ]);
            $pdf->setPaper('a4', 'portrait');

            // Guardar el PDF en storage/app/pdfs (opcional, solo para backup/registros)
            $pdfFileName = 'acta_' . $mettingDocument->code . '_' . time() . '.pdf';
            $pdfPath = storage_path('app/pdfs/' . $pdfFileName);

            // Crear directorio si no existe
            if (!file_exists(storage_path('app/pdfs'))) {
                mkdir(storage_path('app/pdfs'), 0755, true);
            }

            // Guardar el PDF como backup
            $pdf->save($pdfPath);

            $emailsSent = 0;

            // Crear array de jobs para enviar correos
            $emailJobs = [];
            $isAcoficum = auth()->user()->hasRole('acoficum');
            foreach ($mettingDocument->assistants as $assistant) {
                if (!empty($assistant->email)) {
                    // El PDF se genera on-the-fly en el Mailable, no necesitamos la ruta
                    $emailJobs[] = new SendSignedMettingDocumentPDF(
                        $mettingDocument,
                        $assistant,
                        isAcoficum: $isAcoficum
                    );
                    $emailsSent++;
                }
            }

            // Si hay correos para enviar, crear batch con job de limpieza al final
            if (count($emailJobs) > 0) {
                Bus::batch($emailJobs)
                    ->name('Envío de acta firmada: ' . $mettingDocument->code)
                    ->finally(function () use ($pdfPath, $mettingDocument) {
                        // Este job se ejecuta solo cuando TODOS los correos se enviaron exitosamente
                        // Esperar 120 segundos (2 minutos) para asegurar que todos los correos se procesaron
                        DeleteSignedMettingDocumentPDF::dispatch($pdfPath, $mettingDocument->code)
                            ->delay(now()->addSeconds(120));
                    })
                    ->allowFailures() // Permite que algunos correos fallen sin detener el batch
                    ->dispatch();
            }

            return redirect()->back()->with('success', "Se están enviando {$emailsSent} correos con el acta firmada en PDF. El PDF se eliminará automáticamente cuando todos se hayan enviado.");

        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Error al generar y enviar el PDF: ' . $th->getMessage());
        }
    }

    /**
     * Descargar el PDF del acta, esté o no completamente firmada.
     * Si faltan firmas, el PDF se marca como borrador.
     */
    public function downloadActaPDF($code)
    {
        $mettingDocument = MettingDocument::with(['assistants', 'company', 'status'])->where('code', $code)->first();

        if (!$mettingDocument) {
            return redirect()->back()->with('error', 'Acta de reunión no encontrada.');
        }

        // Solo el dueño del acta o quien tenga habilitado ver todas las actas
        $user = auth()->user();
        if (!$user->can_view_all_actas && $mettingDocument->user_id !== $user->id) {
            abort(403, 'No tiene permiso para descargar esta acta.');
        }

        try {
            $pdf = Pdf::loadView('pdf.metting-document-signed', [
                'mettingDocument' => $mettingDocument,
                'isAcoficum' => $user->hasRole('acoficum'),
            ]);
            $pdf->setPaper('a4', 'portrait');

            $fileName = $mettingDocument->status_id == 3
                ? 'acta_' . $mettingDocument->code . '.pdf'
                : 'acta_' . $mettingDocument->code . '_borrador.pdf';

            return $pdf->download($fileName);

        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Error al generar el PDF: ' . $th->getMessage());
        }
    }

    /**
     * Eliminar acta de reunión y todas sus relaciones
     */
    public function destroy($code)
    {
        try {
            $mettingDocument = MettingDocument::where('code', $code)->first();

            if (!$mettingDocument) {
                return redirect()->back()->with('error', 'Acta de reunión no encontrada.');
            }

            $actaName = $mettingDocument->name;

            // El evento deleting() del modelo se encargará de eliminar las relaciones
            $mettingDocument->delete();

            return redirect()->route('metting-documents.index')->with('success', "Acta '{$actaName}' eliminada correctamente junto con todas sus relaciones.");

        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Error al eliminar el acta: ' . $th->getMessage());
        }
    }
}
