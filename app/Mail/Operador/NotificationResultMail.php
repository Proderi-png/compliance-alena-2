<?php

namespace App\Mail\Operador;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;
use App\Services\ConceptPdfService;
use App\Services\ServiceRequests;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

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
    public $is_pep = 'No';

    /**
     * Create a new message instance.
     */
    public function __construct($code, $item, $number_queries)
    {
        $this->code = $code;
        $this->item = $item;
        $this->number_queries = $number_queries;
        $this->is_pep = $item->is_pep ?? 'No';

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
        $this->observations = $item->operador_to_customer_comment ? "Observaciones: " . $item->operador_to_customer_comment : '';

    }
    public function build()
    {
        // Validación de integridad del objeto
        if (!$this->item) {
            Log::error('Item no disponible en NotificationResultMail::build()', [
                'code' => $this->code
            ]);
            throw new \Exception('Item no disponible para generar el PDF');
        }

        // // Asegurar que is_pep tiene un valor válido
        // $this->is_pep = $this->is_pep ?? $this->item->is_pep ?? 'No';

        // // Garantizar que es_pep sea un string válido
        // if (empty($this->is_pep) || !in_array($this->is_pep, ['Sí', 'No'])) {
        //     $this->is_pep = 'No';
        // }

        // Generar el PDF desde la vista Blade exclusiva para el correo
        $consultNumber  = $this->resolveConsultNumber($this->item);
        $operatorData   = ConceptPdfService::resolveOperatorData($this->item);

        $pdf = Pdf::loadView('emails.operador.notification-pdf-email', [
            'item'            => $this->item,
            'consult_number'  => $consultNumber,
            'date'            => $this->date,
            'comment'         => $this->comment,
            'observations'    => $this->observations,
            'color'           => $this->color,
            'is_pep'          => $this->is_pep ?? 'No',
            'operator'        => $operatorData['operator'],
            'signatureBase64' => $operatorData['signatureBase64'],
            'signatureMime'   => $operatorData['signatureMime'],
        ]);

        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'enable_html5_parser' => true,
            'enable_remote'       => true,
            'defaultFont'         => 'dejavu sans',
            'dpi'                 => 96,
        ]);

        // Construir el folderPath en S3
        $date = $this->dateSeparate($this->item->created_at);
        $folderPath = 'CONSULTORES/' . $this->item->user->company->name . "/" . $date['Y'] . "/" . $date['m'] . "/" . $this->item->identification_number;
        $folderlocal = 'pdfs';
        $fileName = 'Resultado_Solicitud_' . uniqid() . '.pdf';

        Storage::disk('public')->put($folderlocal . '/' . $fileName, $pdf->output());
        // Enviar el archivo directamente a S3 sin guardarlo en local
        $link = ServiceRequests::uploadFile("public/" . $folderlocal . '/' . $fileName, $folderPath);

        // Formatear los links correctamente
        $links = count($link) >= 2 ? json_encode(array_values($link), JSON_UNESCAPED_SLASHES) : array_values($link)[0];

        // Guardar la URL en la base de datos
        $this->item->update([
            'concept_document' => $links,
        ]);

        // Enviar el correo con el PDF adjunto (sin necesidad de guardarlo en local)
        return $this->subject('Resultado de solicitud de: ' . $this->item->type_service . ' - ' . $this->item->name_of_the_evaluated)
            ->to($this->item->user->email)
            ->view('emails.operador.notification-result', [
                'item' => $this->item,
                'number_queries' => $this->number_queries,
                'num_consult' => $this->number_queries,
                'date' => $this->date,
                'comment' => $this->comment,
                'observations' => $this->observations,
                'color' => $this->color,
                'is_pep' => $this->is_pep ?? 'No',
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

    private function dateSeparate($created_at)
    {
        $date = Carbon::parse($created_at);

        return array(
            "Y" => $date->format('Y'),
            "m" => $date->format('m'),
            "d" => $date->format('d'),
        );
    }

    private function resolveConsultNumber($item): string
    {
        foreach (['num_consult', 'queries', 'number_queries'] as $field) {
            $value = data_get($item, $field);

            if ($value !== null && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return 'No definido';
    }


}
