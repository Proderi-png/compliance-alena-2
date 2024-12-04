<?php

namespace App\Mail\Operador;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationPolygraphyResultMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tries = 3;
    public $backoff = [10, 30, 60];

    public $code;
    public $item;
    public $response;
    /**
     * Create a new message instance.
     */
    public function __construct($code, $item, $response)
    {
        $this->code = $code;
        $this->item = $item;
        $this->response = $response;
    }

    public function build()
    {
        return $this->subject('Poligrafista respondio al servicio de: '.$this->item->polygraphRequest->type_of_test)
                    ->to($this->item->userOperator->email)
                    ->view('emails.operador.notification-polygraphy-result', ['item' => $this->item, 'response' => $this->response]);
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
