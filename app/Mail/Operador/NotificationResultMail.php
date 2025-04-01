<?php

namespace App\Mail\Operador;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class NotificationResultMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tries = 3;
    public $backoff = [10, 30, 60];

    public $code;
    public $item;
    public $number_queries;
    public $date;
    public $comment;
    public $observations = '';
    public $color;

    /**
     * Create a new message instance.
     */
    public function __construct($code, $item, $number_queries)
    {
        $this->code = $code;
        $this->item = $item;
        $this->number_queries = $number_queries;

        setlocale(LC_TIME, 'es_ES.UTF-8');
        $this->date = Carbon::now()->translatedFormat('d \d\e F \d\e Y');

        if ($item->result == "Desfavorable") {
            $this->color = "#FF0000";
            $this->comment = "presenta a la fecha investigaciones y/o condenas relacionadas con delitos fuentes del Lavado de Activos, Financiamiento del Terrorismo, Financiamiento de la Proliferación de Armas de Destrucción Masiva, Corrupción y Soborno Transnacional.";
        } elseif ($item->result == "Favorable") {
            $this->color = "#008000";
            $this->comment = "no presenta a la fecha investigaciones ni condenas relacionadas con delitos fuentes del Lavado de Activos, Financiamiento del Terrorismo, Financiamiento de la Proliferación de Armas de Destrucción Masiva, ni Corrupción y Soborno Transnacional.";
        } else {
            $this->color = "#FFA500";
            $this->comment = "no presenta a la fecha investigaciones ni condenas relacionadas con delitos fuentes del Lavado de Activos, Financiamiento del Terrorismo, Financiamiento de la Proliferación de Armas de Destrucción Masiva, ni Corrupción y Soborno Transnacional.";
        }
        $this->observations = $item->operador_to_customer_comment
            ? "Observaciones: " . $item->operador_to_customer_comment
            : '';
    }

    public function build()
    {
        // Generar el PDF desde la vista Blade
        $pdf = Pdf::loadView('emails.operador.notification-pdf', [
            'item' => $this->item,
            'number_queries' => $this->number_queries,
            'date' => $this->date,
            'comment' => $this->comment,
            'observations' => $this->observations,
            'color' => $this->color,
        ]);

        // Configurar Las Opciones del archivo PDF
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);
        $pdf->setOption('isFontSubsettingEnabled', true);
        $pdf->setOption('encoding', 'UTF-8');
        $pdf->setOption('dpi', 96);
        $pdf->setOption('defaultFont', 'Arial');


        // Enviar el correo con el PDF adjunto
        return $this->subject('Resultado de solicitud de: ' . $this->item->type_service . ' - ' . $this->item->name_of_the_evaluated)
            ->to($this->item->user->email)
            ->view('emails.operador.notification-result', [
                'item' => $this->item,
                'number_queries' => $this->number_queries,
                'date' => $this->date,
                'comment' => $this->comment,
                'observations' => $this->observations,
                'color' => $this->color,
            ])
            ->attachData($pdf->output(), 'Resultado_Solicitud.pdf', [
                'mime' => 'application/pdf',
            ]);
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
