<?php

namespace App\Livewire\MettingDocument;

use App\Models\MettingDocument\MettingDocument;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class AddComment extends Component
{
    public MettingDocument $mettingDocument;
    public $assistantId;

    public $mettingDocumentCode;
    public $email;
    public $approved;
    public $commentDate;

    public $ipAddress;
    public $browser;
    public $device;

    public $comment = null;

    public $alreadyCommented = false;


    public function mount($mettingDocument, $assistantId, $id_db, $ip_address)
    {
        $this->mettingDocument = $mettingDocument;
        $this->assistantId = $assistantId;
        $this->mettingDocumentCode = $id_db;
        $this->ipAddress = $ip_address;
    }

    protected $rules = [
        'comment' => 'required|string|min:20',
    ];

    protected $messages = [
        'comment.required' => 'Para enviar un comentario, es necesario llenar este campo.',
        'comment.min' => 'El comentario debe contener al menos 20 caracteres.',
    ];

    public function sendComment()
    {
        $this->validate();
        $this->save();
        $this->commentDate = date('Y-m-d H:i:s');
        $this->httpRequest();
        $this->alreadyCommented = true;

        $this->emit('alert', [
            'title' => 'Gracias!',
            'text' => 'Comentario enviado.',
            'icon' => 'info'
        ]);
    }

    private function save()
    {
        // Actualizar los campos de la tabla pivot
        $this->mettingDocument->assistants()->updateExistingPivot($this->assistantId->id, [
            'comment' => $this->comment
        ]);
    }

    private function httpRequest()
    {
        $dataForRequest = [
            'id_db' => $this->mettingDocumentCode,
            'email' => $this->email,
            'comment' => $this->comment,
            'comment_date' => $this->commentDate
        ];

        // return dd(response()->json($dataForRequest));

        // Enviar solicitud http a Power Automate
        // $response = Http::post(
        //     // 'https://prod-13.brazilsouth.logic.azure.com:443/workflows/6f6129a41545419482fdfa9b90459f11/triggers/manual/paths/invoke?api-version=2016-06-01&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=btZ5_95BvrjFp4VEvEsR3thCOPADqymqaOeCxPJGIjo',
        //     'https://defaulta705b4b9a7ce407a8a7e6458eb5dd4.16.environment.api.powerplatform.com:443/powerautomate/automations/direct/workflows/6f6129a41545419482fdfa9b90459f11/triggers/manual/paths/invoke?api-version=1&sp=%2Ftriggers%2Fmanual%2Frun&sv=1.0&sig=ybeefF0kls9ueiItDj3Xf7gPfWMLJbOfWSxSECMNaPI',
        //     $dataForRequest
        // );
    }

    public function render()
    {
        return view('livewire.metting-document.add-comment');
    }
}
