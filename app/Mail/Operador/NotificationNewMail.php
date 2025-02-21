<?php

namespace App\Mail\Operador;

use App\Models\Role;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificationNewMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tries = 3;
    public $backoff = [10, 30, 60];
    public $code;
    public $item;
    public $destinatario;
    public $copia = null;

    /**
     * Create a new message instance.
     */
    public function __construct($code,$item)
    {
        $this->code = $code;
        $this->item = $item;
        $this->setEmails();
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $build = $this->subject("Nueva solicitud de: {$this->item->type_service} - {$this->item->name_of_the_evaluated}")
                    ->to($this->destinatario);
        
        if ($this->copia) {
            $build->cc($this->copia);
        }
        
        return $build->view('emails.operador.notification-new', ['item' => $this->item]);
    }

    private function setEmails()
    {
        $roles = Role::whereIn('name', ['Operador', 'Root'])->get()->sortByDesc(fn($role) => $role->name === 'Operador');
        
        $correos = $roles->flatMap(fn($role) => $role->users->pluck('email'))->unique()->values()->toArray();
        
        $this->destinatario = array_shift($correos);
        $this->copia = count($correos) ? (count($correos) === 1 ? $correos[0] : $correos) : null;
    }
}
