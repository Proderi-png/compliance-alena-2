<?php

namespace App\Mail\Operador;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationStatusProcessMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tries = 3;
    public $backoff = [10, 30, 60];

    public $code;
    public $item;
    public $agendamiento = NULL;
    public $status = [
        'Visita domiciliaria agendada'      => "date_of_visit",
        'Visita domiciliaria reprogramada'  => "date_of_visit",
        'Poligrafia agendada'               => "date_of_polygraphy",
        'Poligrafia reprogramada'           => "date_of_polygraphy",
    ];

    /**
     * Create a new message instance.
     */
    public function __construct($code,$item)
    {
        $this->code = $code;
        $this->item = $item;

        if(array_key_exists($item->status,$this->status))
        {
            $key =$this->status[ $item->status ];
            $this->agendamiento = $item->$key;
        }
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Su solicitud ha cambiado de estado: '.$this->item->status.' - '.$this->item->name_of_the_evaluated)
                    ->to($this->item->user->email)
                    ->view('emails.operador.notification-status-process', ['item' => $this->item, 'agendamiento' => $this->agendamiento]);
    }

    /**
     * Get the message envelope.
     */
    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: 'Notification Status Process Mail',
    //     );
    // }

    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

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
