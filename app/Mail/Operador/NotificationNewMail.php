<?php

namespace App\Mail\Operador;

use App\Models\Role;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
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
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $this->getemails();
        return $this->subject('Nueva solicitud de: '.$this->item->type_service.' - '.$this->item->name_of_the_evaluated)
                    ->to($this->destinatario)
                    ->cc($this->copia)
                    ->view('emails.operador.notification-new', ['item' => $this->item]);
    }

    private function getemails()
    {
        $rolOperador = Role::where('name', 'Operador')->first();

        $correos = [];
        if ($rolOperador) {
            $correos = $rolOperador->users->pluck('email')->toArray();
        }else{
            $rolRoot = Role::where('name', 'Root')->first();
            $correos = $rolRoot->users->pluck('email')->toArray();
        }
        if(count($correos) == 1)
        {
            $this->destinatario = $correos[0] ?? null;
        }elseif(count( $correos) >= 2){
            $this->destinatario = $correos[0] ?? null;
            $copias = array_slice($correos, 1);
            if(count($copias) == 1)
            {
                $this->copia = $copias[0];
            }else
            {
                $this->copia = $copias;
            }
        }
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
