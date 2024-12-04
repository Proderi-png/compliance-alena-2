<?php

namespace App\Mail\Operador;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationPolygraphyMail extends Mailable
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
        return $this->subject('Asignación de: '.$this->item->type_service.' para '.$this->item->date_of_polygraphy.' - '.$this->item->name_of_the_evaluated)
                    ->to($this->item->provider_polygraphy->email)
                    ->view('emails.operador.notification-polygraphy', ['item' => $this->item]);
    }

    /**
     * Get the message envelope.
     */
    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: 'Notification Polygraphy Mail',
    //     );
    // }

    // /**
    //  * Get the message content definition.
    //  */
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
