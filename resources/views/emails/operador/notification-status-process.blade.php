<x-email-layout>
    @php
        $isIntensified = $item->status === 'Intensificada';
    @endphp

    <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" role="presentation"
        style="border-collapse:separate;border-spacing:0;border:1px solid #e1effc;background:#ffffff;border-radius:12px;box-shadow:0 12px 20px #ccc;">
        <tr>
            <td align="center" style="padding:30px 30px 22px;">
                <h2 style="margin:0;line-height:34px;font-family:'Roboto Condensed','Arial Narrow',Arial,sans-serif;font-size:28px;font-weight:normal;color:#151d41;">
                    Notificación de cambio de estado
                </h2>
            </td>
        </tr>

        <tr>
            <td style="padding:0 30px;">
                <div style="border-top:1px solid #e1effc;"></div>
            </td>
        </tr>

        <tr>
            <td align="left" style="padding:22px 30px 18px;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;color:#6c7083;font-size:16px;line-height:24px;">
                <p style="margin:0 0 14px;">Hola.</p>
                <p style="margin:0;">
                    Su solicitud de <strong>{{ $item->type_service }}</strong>, para el evaluado:
                    <strong>{{ $item->name_of_the_evaluated }}</strong>, identificado con la cédula:
                    <strong>{{ $item->identification_number }}</strong>, ahora tiene el estado de:
                    <br>
                    <strong style="color:#0000ee;">{{ $item->status }}</strong>
                </p>
            </td>
        </tr>

        <tr>
            <td style="padding:0 30px;">
                <div style="border-top:1px solid #e1effc;"></div>
            </td>
        </tr>

        <tr>
            <td align="left" style="padding:18px 30px;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;color:#6c7083;font-size:16px;line-height:24px;">
                @if($item->operador_to_customer_comment)
                    <p style="margin:0 0 4px;"><strong>Comentarios:</strong></p>
                    <p style="margin:0;white-space:pre-line;">{{ $item->operador_to_customer_comment }}</p>
                @endif

                @if($isIntensified && $item->intensified_reason)
                    @if($item->operador_to_customer_comment)
                        <div style="border-top:1px solid #e1effc;margin:16px 0;"></div>
                    @endif
                    <p style="margin:0 0 4px;"><strong>Motivo de la intensificación:</strong></p>
                    <p style="margin:0;white-space:pre-line;">{{ $item->intensified_reason }}</p>
                @endif

                @if($isIntensified && $item->ddi_requested_docs)
                    @if($item->operador_to_customer_comment || $item->intensified_reason)
                        <div style="border-top:1px solid #e1effc;margin:16px 0;"></div>
                    @endif
                    <p style="margin:0 0 4px;"><strong>Documentos adicionales solicitados:</strong></p>
                    <p style="margin:0;white-space:pre-line;">{{ $item->ddi_requested_docs }}</p>
                    <div style="border-top:1px solid #e1effc;margin:16px 0 12px;"></div>
                    <p style="margin:0;padding:10px 14px;background:#f5f6f8;border-radius:6px;text-align:center;font-size:13px;line-height:20px;color:#8993a3;">
                        <strong style="font-weight:600;color:#737d8d;">Consejo:</strong>
                        Puedes adjuntarlos desde la plataforma, en la opción
                        <strong style="font-weight:600;color:#737d8d;">“Adjuntar documentos adicionales”</strong>
                        de su solicitud.
                    </p>
                @endif
            </td>
        </tr>

        <tr>
            <td style="padding:0 30px;">
                <div style="border-top:1px solid #e1effc;"></div>
            </td>
        </tr>

        <tr>
            <td align="left" style="padding:18px 30px 30px;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;color:#6c7083;font-size:16px;line-height:24px;">
                <p style="margin:0 0 4px;"><strong>Información adicional:</strong></p>
                <p style="margin:0;">
                    Código de solicitud: {{ $item->code }}<br>
                    Tipo de solicitud: {{ $item->type_service }}<br>
                    Fecha de modificación: {{ $item->updated_at }}
                </p>
            </td>
        </tr>
    </table>
</x-email-layout>
