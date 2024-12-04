<?php

namespace App\Livewire\Module\ServiceRequest;

use Livewire\Component;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Hidden;

use Illuminate\Support\Facades\Crypt;

class ImportMassiveServiceRequestLivewire extends Component implements HasForms
{
    use InteractsWithForms;
    public $idRowList;
    public $code;
    public $response = 'activo';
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
    public $token;
    public $detoken;


    public function mount()
    {

        $payload = [
            'user_id' => 1,
            'email' => 'usuario@example.com',
            'exp' => now()->addHour()->timestamp,
        ];

        $token = Crypt::encryptString(json_encode($payload));
        $this->form->fill([
            "token" => $token,
        ]);
        // $this->detoken = Crypt::decryptString($this->token);
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make()
                ->schema([
                    Hidden::make('token'),
                    FileUpload::make('formats')
                        ->label('informe')
                        // ->required()
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                            return (string) str($this->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-poligrafista-');
                        })
                        ->maxSize(5024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function($record){
                            return $this->response === 'activo';
                        })
                        ,
                    ]),
        ];
    }

    public function submit()
    {
        $this->form->getState();
        dd($this->token);
        $this->dispatch('alert', [
            'title' => 'Gracias!',
            'text'  => 'informe enviado.',
            'icon'  => 'success'
        ]);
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
        return view('livewire.module.servicerequest.import-massive-service-reqest-livewire');
    }
}
