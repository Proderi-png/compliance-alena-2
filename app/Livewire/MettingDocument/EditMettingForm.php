<?php

namespace App\Livewire\MettingDocument;

use App\Models\CompaniesModel;
use App\Models\Company;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\MettingDocument\Assistant;
use App\Models\MettingDocument\MettingDocument;
use App\Jobs\SendMettingDocumentSignatureEmail;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;

class EditMettingForm extends Component implements Forms\Contracts\HasForms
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
    public $existingEvidencePhotos = [];

    // Registro a editar
    public ?MettingDocument $record = null;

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
                ->directory(fn () => 'metting-documents/' . $this->record->code . '/evidences')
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
     * Sincronizar las fotos de evidencia: borrar las quitadas y registrar las nuevas
     */
    private function syncEvidencePhotos()
    {
        // Fotos quitadas por el usuario en esta edicion
        $removed = array_diff($this->existingEvidencePhotos, $this->evidencePhotos);
        foreach ($removed as $path) {
            $evidence = $this->record->evidences()->where('path', $path)->first();
            if ($evidence) {
                Storage::disk($evidence->disk ?: 's3')->delete($evidence->path);
                $evidence->delete();
            }
        }

        // Fotos nuevas subidas en esta edicion
        $added = array_diff($this->evidencePhotos, $this->existingEvidencePhotos);
        foreach ($added as $path) {
            $this->record->evidences()->create([
                'disk' => 's3',
                'path' => $path,
                'original_name' => basename($path),
                'uploaded_by' => Auth::user()->id,
            ]);
        }

        $this->existingEvidencePhotos = $this->evidencePhotos;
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

        // Sincronizar fotos de evidencia
        $this->syncEvidencePhotos();

        // Actualizar registro en la base de datos
        $this->record->update([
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
            'status_id' => 1, // Resetear a "Sin firmar" cuando se edita
        ]);

        /**
         * Sincronizar asistentes y limpiar firmas previas
         * Valida si hay cambios en los datos existentes y los actualiza si es necesario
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

                // Limpiar datos de firma previa (resetear a null)
                $assistantsIds[$existAssistant->id] = [
                    'type' => $assistant['type'],
                    'approved' => null,
                    'ip_address' => null,
                    'browser' => null,
                    'device' => null,
                    'comment' => null,
                    'approval_date' => null,
                ];
            } else {
                $createAssistant = Assistant::create([
                    'fullname' => $assistant['fullname'],
                    'position' => $assistant['position'],
                    'email' => $assistant['email'],
                ]);
                $assistantsIds[$createAssistant->id] = [
                    'type' => $assistant['type'],
                    'approved' => null,
                    'ip_address' => null,
                    'browser' => null,
                    'device' => null,
                    'comment' => null,
                    'approval_date' => null,
                ];
            }
        }

        // Sincronizar la relación (reemplaza los asistentes actuales y limpia las firmas)
        $this->record->assistants()->sync($assistantsIds);

        // ============================================================
        // NUEVO SISTEMA: Reenviar correos de firma automáticamente
        // ============================================================
        // Recargar el modelo para obtener los asistentes actualizados
        $this->record->refresh();

        $fromEmail = auth()->user()->hasRole('acoficum')
            ? 'notificacion@notificaciones.acoficum.org'
            : 'noreply@notificaciones.compliance.proderi.com';

        // Enviar correo a cada asistente
        foreach ($this->record->assistants as $assistant) {
            if ($assistant->email) {
                SendMettingDocumentSignatureEmail::dispatch($this->record, $assistant, $fromEmail);
            }
        }

        // Redirigir al índice con mensaje de sesión
        return redirect()->route('metting-documents.index')
            ->with('success', 'Acta actualizada correctamente. Las firmas anteriores han sido borradas y se están reenviando los correos a los participantes.');
    }

    public function mount(MettingDocument $mettingDocument)
    {
        // Asignar el registro a editar
        $this->record = $mettingDocument;

        // Cargar datos del acta
        $this->name = $mettingDocument->name;
        $this->customer = $mettingDocument->company_id;
        $this->date = $mettingDocument->date;
        $this->date_start = $mettingDocument->date_start;
        $this->date_end = $mettingDocument->date_end;
        $this->modality = $mettingDocument->modality;
        $this->objective = $mettingDocument->objective;
        $this->work_schedule = $mettingDocument->work_schedule;
        $this->performed_activities = $mettingDocument->performed_activities;
        $this->conclusions_and_commitments = $mettingDocument->conclusions_and_commitments;

        // Cargar asistentes
        $this->inputs = collect();
        if ($mettingDocument->assistants && $mettingDocument->assistants->count()) {
            foreach ($mettingDocument->assistants as $assistant) {
                $this->inputs->push([
                    'id' => $assistant->id,
                    'fullname' => $assistant->fullname,
                    'position' => $assistant->position,
                    'email' => $assistant->email,
                    'type' => $assistant->pivot->type ?? 'Participante',
                ]);
            }
        }

        // Cargar fotos de evidencia existentes
        $this->existingEvidencePhotos = $mettingDocument->evidences()->pluck('path')->toArray();
        $this->evidencePhotos = $this->existingEvidencePhotos;
        $this->form->fill(['evidencePhotos' => $this->evidencePhotos]);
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
        return view('livewire.metting-document.edit-metting-form', compact('customers'));
    }
}
