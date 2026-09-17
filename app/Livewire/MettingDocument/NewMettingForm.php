<?php

namespace App\Livewire\MettingDocument;

use App\Models\CompaniesModel;
use App\Models\Company;
use Livewire\Component;
use Illuminate\Support\Str;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use App\Jobs\SendMettingDocumentSignatureEmail;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;

class NewMettingForm extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    /**
     * Propiedades
     */
    public $name = null, $customer = null, $date = null, $date_start = null, $date_end = null, $modality = "virtual", $objective = null;
    public $work_schedule = null, $performed_activities = null, $conclusions_and_commitments = null;
    public ?Collection $inputs;
    public $dataForRequest = null;
    public $uniqid = null;
    public $customerName = null;
    public $search = "";
    public $openSearch = false;
    public $searchAssistants = [];

    // Fotos de evidencia
    public $evidencePhotos = [];

    protected $rules = [
        'name' => 'required',
        'customer' => 'required',
        'date' => 'required|before_or_equal:today',
        'date_start' => "required",
        'date_end' => 'required',
        'modality' => 'required',
        'inputs.*.fullname' => 'required|distinct',
        'inputs.*.position' => 'required',
        'inputs.*.email' => 'required|distinct',
        'inputs.*.type' => 'required',
        'objective' => 'required',
        'work_schedule' => 'required',
        'performed_activities' => 'required',
        'conclusions_and_commitments' => 'required',
    ];

    /**
     * Personalizar los mensajes de validación
     */
    protected $messages = [
        'date.before_or_equal' => 'Debe ser una fecha anterior o igual a hoy.',
        'inputs.*.fullname.distinct' => 'El campo nombre completo contiene un valor duplicado.',
        'inputs.*.email.distinct' => 'El campo email contiene un valor duplicado.',
        'inputs.*.fullname.required' => 'Este campo es requerido.',
        'inputs.*.position.required' => 'Este campo es requerido.',
        'inputs.*.email.required' => 'Este campo es requerido.',
        'inputs.*.type.required' => 'Este campo es requerido.',
    ];

    /**
     * Agregar un nuevo input a la coleccion de inputs
     */
    public function addInput($id = '', $fullname = '', $position = '', $email = '')
    {
        $this->inputs->push(['id' => $id, 'fullname' => $fullname, 'position' => $position, 'email' => $email, 'type' => 'Participante']);
    }

    public function addInputFromSearch($id = '', $fullname = '', $position = '', $email = '')
    {
        if (!$this->inputs->contains('email', $email)) {
            $this->inputs->push(['id' => $id, 'fullname' => $fullname, 'position' => $position, 'email' => $email, 'type' => 'Participante']);
            $this->dispatch('showMessage', [
                'element' => 'assistant-message-added',
                'msg' => 'Asistente añadido <i class="fa-solid fa-check"></i>'
            ]);
        } else {
            $this->dispatch('showMessage', [
                'element' => 'assistant-message-added',
                'msg' => 'No se permiten asistentes duplicados <i class="fa-solid fa-xmark"></i>'
            ]);
        }

        // Resetear búsqueda y cerrar dropdown
        $this->search = '';
        $this->openSearch = false;
        $this->searchAssistants = [];
    }

    /**
     * Remover un input de la coleccion de inputs
     */
    public function removeInput($key)
    {
        $this->inputs->pull($key);
    }

    /**
     * Esquema del formulario de Filament para las fotos de evidencia
     */
    protected function getFormSchema(): array
    {
        return [
            FileUpload::make('evidencePhotos')
                ->hiddenLabel()
                ->disk('s3')
                ->directory(fn () => 'metting-documents/' . $this->uniqid . '/evidences')
                ->visibility('public')
                ->image()
                ->previewable(false)
                ->multiple()
                ->maxFiles(10)
                ->maxSize(5120)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
        ];
    }

    /**
     * Funcion encargada de acceder a la base de datos y guardar u obtener registros
     */
    public function save()
    {
        // Obtener el nombre del cliente
        $this->customerName = CompaniesModel::find($this->customer, ['name']);

        // Guardar registros en tabla metting_documents
        $mettingDocument = MettingDocument::create([
            'code' => $this->uniqid,
            'name' => $this->name,
            'date' => $this->date,
            'date_start' => $this->date_start,
            'date_end' => $this->date_end,
            'modality' => $this->modality,
            'objective' => $this->objective,
            'work_schedule' => $this->work_schedule,
            'performed_activities' => $this->performed_activities,
            'conclusions_and_commitments' => $this->conclusions_and_commitments,
            'company_id' => $this->customer,
            'user_id' => Auth::user()->id,
            'status_id' => 1
        ]);

        /**
         * Guardar registros en la tabla assistants.
         * Es necesario guardar el id de cada registro en un array, para luego hacer un attach entre assistants y metting_document
         * Además, se valida si hay cambios en los datos existentes y se actualizan si es necesario
         */
        $assistantsIds = [];
        foreach ($this->inputs as $assistant) {

            // Verificar si el asistente ya existe
            $existAssistant = Assistant::where('email', $assistant['email'])->first();

            if ($existAssistant !== null) {
                // Validar si hay cambios en los datos del asistente
                $hasChanges = false;

                if ($existAssistant->fullname !== $assistant['fullname'] ||
                    $existAssistant->position !== $assistant['position']) {
                    $hasChanges = true;
                }

                // Si hay cambios, actualizar los datos
                if ($hasChanges) {
                    $existAssistant->update([
                        'fullname' => $assistant['fullname'],
                        'position' => $assistant['position'],
                    ]);
                }

                array_push($assistantsIds, $existAssistant->id);
                $mettingDocument->assistants()->attach($existAssistant->id, ['type' => $assistant['type']]);
            } else {
                $createAssistant = Assistant::create([
                    'fullname' => $assistant['fullname'],
                    'position' => $assistant['position'],
                    'email' => $assistant['email'],
                ]);
                array_push($assistantsIds, $createAssistant->id);
                $mettingDocument->assistants()->attach($createAssistant->id, ['type' => $assistant['type']]);
            }
        }

        // Guardar las fotos de evidencia subidas
        foreach ($this->evidencePhotos as $path) {
            $mettingDocument->evidences()->create([
                'disk' => 's3',
                'path' => $path,
                'original_name' => basename($path),
                'uploaded_by' => Auth::user()->id,
            ]);
        }
    }

    public function resetProperties()
    {
        $this->reset([
            'name',
            'customer',
            'date',
            'date_start',
            'date_end',
            'modality',
            'objective',
            'work_schedule',
            'performed_activities',
            'conclusions_and_commitments',
            'dataForRequest',
            'uniqid',
            'customerName',
            'evidencePhotos',
        ]);

        $this->fill([
            'date' => date('Y-m-d'),
            'date_end' => date('H:i'),
            'uniqid' => uniqid('AR'),
            'inputs' => collect([
                [
                    'id' => $this->getIdUserAuth(),
                    'fullname' => Auth::user()->name . ' ' . Auth::user()->lastname,
                    'position' => '',
                    'email' => Auth::user()->email,
                    'type' => 'Organizador'
                ]
            ]),
        ]);

        $this->form->fill(['evidencePhotos' => []]);
    }

    public function submit()
    {
        // Validar las reglas
        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $countErrors = count($e->validator->failed());
            $this->dispatch('toast', [
                'title' => "Hay ($countErrors) errores en el acta.",
                'icon' => 'error'
            ]);
            $this->validate();
        }

        // Forzar el guardado de las fotos de evidencia en S3 y obtener sus rutas finales
        $this->form->getState();

        // Guardar registros en la base de datos
        $this->save();

        // ============================================================
        // SISTEMA ANTIGUO CON POWER AUTOMATE (COMENTADO)
        // ============================================================
        // // Crear la estructura de datos para la solicitud a Power Automate
        // $this->dataForRequest = [
        //     'id_db' => $this->uniqid,
        //     'metting' => $this->name,
        //     "customer" => Str::upper($this->customerName['name']),
        //     "identification" => [
        //         "date" => $this->date,
        //         "date_start" => $this->date_start,
        //         "date_end" => $this->date_end,
        //         "modality" => $this->modality
        //     ],
        //     'attendance' => $this->inputs,
        //     "objective" => $this->objective,
        //     "work_schedule" => $this->work_schedule,
        //     "performed_activities" => $this->performed_activities,
        //     "conclusions_and_commitments" => $this->conclusions_and_commitments,
        // ];
        // // Solicitud http a Power Automate
        // $response = Http::post(
        //     'https://defaulta705b4b9a7ce407a8a7e6458eb5dd4.16.environment.api.powerplatform.com:443/powerautomate/automations/direct/workflows/1628b706559e452a9059d779eda47123/triggers/manual/paths/invoke?api-version=1&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=IXa8FaXosAUEMHRGiS3He_V5bermydwwUrylDUx5Dic',
        //     $this->dataForRequest
        // );

        // ============================================================
        // NUEVO SISTEMA: Enviar correos de firma automáticamente
        // ============================================================
        $mettingDocument = MettingDocument::where('code', $this->uniqid)->first();

        if ($mettingDocument) {
            $fromEmail = auth()->user()->hasRole('acoficum')
                ? 'notificacion@notificaciones.acoficum.org'
                : 'noreply@notificaciones.compliance.proderi.com';

            // Enviar correo a cada asistente
            foreach ($mettingDocument->assistants as $assistant) {
                if ($assistant->email) {
                    SendMettingDocumentSignatureEmail::dispatch($mettingDocument, $assistant, $fromEmail);
                }
            }
        }

        // Resetear propiedades
        $this->resetProperties();

        // Redirigir al índice con mensaje de sesión
        return redirect()->route('metting-documents.index')
            ->with('success', 'Acta creada correctamente. Los correos de firma se están enviando a los participantes.');
    }

    public function mount()
    {
        $this->fill([
            'date' => date('Y-m-d'),
            'date_end' => date('H:i'),
            'uniqid' => uniqid('AR'),
            'inputs' => collect([
                [
                    'id' => $this->getIdUserAuth(),
                    'fullname' => Auth::user()->name . ' ' . Auth::user()->lastname,
                    'position' => '',
                    'email' => Auth::user()->email,
                    'type' => 'Organizador'
                ]
            ]),
        ]);

        $this->form->fill(['evidencePhotos' => []]);
    }

    // Validar si el usuario autenticado existe en la tabla asistentes
    private function getIdUserAuth()
    {
        $assistant = Assistant::where('email', Auth::user()->email)->first();

        // Si el asistente ya existe
        if ($assistant !== null) {
            return $assistant->id;
        }
        // Si no retorna vacio
        return '';
    }

    function updatedSearch($value, $key)
    {
        if ($this->search !== '') {
            $assistants = Assistant::where('fullname', 'LIKE', '%' . $value . '%')
                ->orWhere('email', 'LIKE', '%' . $value . '%')
                ->take(10)
                ->get();
            $this->searchAssistants = $assistants;
            $this->openSearch = true;
        } else {
            $this->openSearch = false;
            $this->searchAssistants = [];
        }
    }

    public function render()
    {
        // Obtener la coleccion de customers
        $customers = companiesmodel::all(['id', 'name']);
        return view('livewire.metting-document.new-metting-form', compact('customers'));
    }
}
