<?php

namespace App\Mail\Operador;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationResultMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tries = 3;
    public $backoff = [10, 30, 60];

    public $code;
    public $item;
    /**
     * Create a new message instance.
     */
    public function __construct($code, $item)
    {
        $this->code = $code;
        $this->item = $item;
    }

    public function build()
    {
        return $this->subject('Resultado de solicitud de: '.$this->item->type_service.' - '.$this->item->name_of_the_evaluated)
                    ->to($this->item->user->email)
                    ->view('emails.operador.notification-result', ['item' => $this->item]);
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
