<x-email-layout>
    <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" style="mso-table-lspace:0;mso-table-rspace:0;border-collapse:separate;border-spacing:0;border-left:1px solid #e1effc;border-right:1px solid #e1effc;border-top:1px solid #e1effc;border-bottom:1px solid #e1effc;background-color:#fff;border-radius:12px;box-shadow:0 20px 20px #ccc" role="presentation">
        <tr style="border-collapse:collapse">
            <td align="center" class="es-m-txt-l" style="padding:0;margin:0;padding-top:30px;padding-left:30px;padding-right:30px">
                <h2 style="margin:0;line-height:34px;mso-line-height-rule:exactly;font-family:'Roboto Condensed','Arial Narrow',Arial,sans-serif;font-size:28px;font-style:normal;font-weight:normal;color:#151d41">
                    Notificación de cambio de estado
                </h2>
            </td>
        </tr>
        <tr style="border-collapse:collapse">
            <td align="left" style="margin:0;padding-top:35px;padding-bottom:30px;padding-left:30px;padding-right:30px">
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Hola.
                    <br />
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Su solicitud de
                    <strong>{{$item->type_service}}</strong>, para el evaluado: <strong>{{$item->name_of_the_evaluated}}</strong>, identificado con la cédula: <strong>{{$item->identification_number}}</strong>, ahora tiene el estado de:
                    <span style="color:blue; font-weight: 600;">{{$item->status}} </span>
                    <br />
                    @if($agendamiento)
                    <strong>Fecha de agendamiento: </strong> <br>
                        {{$agendamiento}}
                    <br></br>
                    @endif
                    <strong>Comentarios: </strong>
                    <br>
                    {{$item->operador_to_customer_comment}}
                    <br />
                    @if($item->status === 'Intensificada' && $item->ddi_requested_docs)
                    <strong>Documentos adicionales solicitados: </strong>
                    <br>
                    {{$item->ddi_requested_docs}}
                    <br />
                    Puede adjuntarlos desde la plataforma, en la opción "Adjuntar documentos adicionales" de su solicitud.
                    <br />
                    @endif
                    <strong>Información adicional:</strong>
                    <br />
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Código de solicitud: {{$item->code}}
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Tipo de solicitud: {{$item->type_service}}
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Fecha de modificación: {{$item->updated_at}}
                </p>
            </td>
        </tr>
    </table>

</x-email-layout>
