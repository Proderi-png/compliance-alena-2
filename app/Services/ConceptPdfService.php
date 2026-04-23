<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ConceptPdfService
{
    /**
     * Generar PDF del concepto emitido
     *
     * @param $item ServiceRequestModel
     * @return \Barryvdh\DomPDF\PDF
     */
    public static function generateConceptPdf($item)
    {
        setlocale(LC_TIME, 'es_ES.UTF-8');
        $date = Carbon::now()->translatedFormat('d \d\e F \d\e Y');

        // Determinar el comentario según el resultado
        $comment = '';
        $color = '';

        if ($item->result == "Desfavorable") {
            $color = "#FF0000";
            $comment = "presenta a la fecha investigaciones y/o condenas relacionadas con delitos fuentes del Lavado de Activos, Financiamiento del Terrorismo, Financiamiento de la Proliferación de Armas de Destrucción Masiva, Corrupción y Soborno Transnacional.";
        } elseif ($item->result == "Favorable") {
            $color = "#008000";
            $comment = "no presenta a la fecha investigaciones ni condenas relacionadas con delitos fuentes del Lavado de Activos, Financiamiento del Terrorismo, Financiamiento de la Proliferación de Armas de Destrucción Masiva, ni Corrupción y Soborno Transnacional.";
        } else {
            $color = "#FFA500";
            $comment = "no presenta a la fecha investigaciones ni condenas relacionadas con delitos fuentes del Lavado de Activos, Financiamiento del Terrorismo, Financiamiento de la Proliferación de Armas de Destrucción Masiva, ni Corrupción y Soborno Transnacional.";
        }

        $observations = "Observaciones: "  . ($item->operador_to_customer_comment ? "Observaciones: " . $item->operador_to_customer_comment : '');

        // Asegurar que is_pep tiene un valor válido
        $is_pep = $item->is_pep ?? 'No';

        $consultNumber = self::resolveConsultNumber($item);

        // Generar el PDF desde la vista Blade
        $pdf = Pdf::loadView('emails.operador.notification-pdf', [
            'item' => $item,
            'date' => $date,
            'comment' => $comment,
            'observations' => $observations,
            'color' => $color,
            'is_pep' => $is_pep,
            'consult_number' => $consultNumber,
        ]);

        // Configurar las opciones del PDF
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);
        $pdf->setOption('isFontSubsettingEnabled', true);
        $pdf->setOption('encoding', 'UTF-8');
        $pdf->setOption('dpi', 96);
        $pdf->setOption('defaultFont', 'Arial');

        return $pdf;
    }

    /**
     * Obtener nombre del archivo PDF
     *
     * @param $item ServiceRequestModel
     * @return string
     */
    public static function getFileName($item)
    {
        return 'Concepto_' . $item->code . '_' . date('Ymdhis') . '.pdf';
    }

    private static function resolveConsultNumber($item): string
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
