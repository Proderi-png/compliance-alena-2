<?php

namespace App\Mail\Operador;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificationDdiDocumentsMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tries = 3;
    public $backoff = [10, 30, 60];

    public $item;

    public function __construct($item)
    {
        $this->item = $item;
    }

    public function build()
    {
        return $this->subject('El cliente adjuntó documentos adicionales (DDI) - ' . $this->item->name_of_the_evaluated)
                    ->to($this->item->userOperator->email)
                    ->view('emails.operador.notification-ddi-documents', ['item' => $this->item]);
    }
}
