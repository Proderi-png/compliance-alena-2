<?php

namespace App\Livewire\Module\ServiceRequest;

use App\Services\ServiceRequests;
use Livewire\Component;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

use Illuminate\Support\Facades\Mail;
use App\Mail\Operador\NotificationPolygraphyResultMail;
use App\Mail\Operador\NotificationVisitResultMail;

class AddCommentServiceRequestLivewire extends Component implements HasForms
{
    use InteractsWithForms;

    public $idRowList;
    public $code;
    public $response;
    public $comment = null;
    public $serviceRequest;
    public $commentDate;
    public $alreadyCommented = false;
    public $typeService;
    public $formats = [];
    public $service;
    public $status = [
        "Terminado" => "Realizado",
        "Cancelado" => "Cancelada"
    ];

    public function mount($code,$response, $service)
    {

        $this->code = $code;
        $this->serviceRequest = ServiceRequests::findByCode($code);
        $this->response = $response;
        $this->service = $service;

        $this->form->fill([
            'comment' => $this->comment,
            'formats' => $this->formats
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            FileUpload::make('formats')
                ->label('informe')
                ->required()
                ->disk('local')
                ->visibility('public')
                ->multiple()
                ->directory('ope-service-request')
                ->maxFiles(1)
                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                    return (string) str($this->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-poligrafista-');
                })
                ->maxSize(20000)
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
                    'application/msword', // .doc
                    'application/vnd.ms-excel', // .xls
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
                    'application/vnd.ms-powerpoint', // .ppt
                    'application/vnd.openxmlformats-officedocument.presentationml.presentation', // .pptx
                    'application/zip', // .zip
                    'application/x-rar-compressed', // .rar
                    'application/x-zip-compressed',
                    'application/vnd.rar',
                    'image/jpeg',
                    'image/png'
                ])

                ->visible(function($record){
                    return $this->response === 'Terminado';
                })
                ,
            Textarea::make('comment')
                ->label('Comentarios')
                ->rows(3)
                ->cols(3)
                ->minLength(2)
                ->maxLength(255)
                ->reactive()
                ->required(function($record){
                    return $this->response === 'Servicio cancelado';
                }),
        ];
    }

    public function submit()
    {
        $this->form->getState();
        $this->save();
        $this->alreadyCommented = true;
        $this->dispatch('alert', [
            'title' => 'Gracias!',
            'text'  => 'informe enviado.',
            'icon'  => 'success'
        ]);
    }

    // ================================
    // save() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria, Estudio de seguridad, Estudio de confiabilidad
    // ================================
    private function save()
    {
        $services = [
            "Visita domiciliaria"       => "date_of_visit_finalized",
            "Poligrafia"                => "date_of_polygraphy_finalized",
            "Estudio de seguridad"      => "date_of_visit_finalized",
            "Estudio de confiabilidad"  => "date_of_visit_finalized"
        ];

        $service = [
            "poligrafia" => "date_of_polygraphy_finalized",
            "visita"     => "date_of_visit_finalized",
        ];

        $folderPath = 'CLIENTES/'.$this->serviceRequest->user->company->name."/".date('Y')."/".date('m')."/".$this->serviceRequest->name_of_the_evaluated;
        // $link       = ServiceRequests::storageResult($this->formats, $folderPath);
        $link = ServiceRequests::uploadFile($this->formats, $folderPath);



        $this->serviceRequest->update([
            'supplier_result_document'      => array_values($link)[0],
            'supplier_comment'              => $this->comment,
            'supplier_status'               => $this->status[$this->response] ?? null,
            $service[$this->service]        => now(),
        ]);
        if($this->serviceRequest->type_service == "Poligrafia" )
        {
            Mail::queue(new NotificationPolygraphyResultMail($this->code, $this->serviceRequest,$this->response));
        }else
        {
            Mail::queue(new NotificationVisitResultMail( $this->code, $this->serviceRequest,$this->response));
        }
    // ================================
    // FIN save() — LEGACY
    // ================================
    }

    protected $rules = [
        'comment' => 'required|string',
        'formats' => 'required|array'
    ];

    protected $messages = [
        'comment.required'  => 'Para enviar un comentario, es necesario llenar este campo.',
        'comment.min'       => 'El comentario debe contener al menos 20 caracteres.',
        'formats'           => 'Se requiere que se suba el informe'
    ];

    public function render()
    {
        return view('livewire.module.servicerequest.add-comment-service-request-livewire');
    }
}
