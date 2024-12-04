<x-email-layout>

    <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" style="mso-table-lspace:0;mso-table-rspace:0;border-collapse:separate;border-spacing:0;border-left:1px solid #e1effc;border-right:1px solid #e1effc;border-top:1px solid #e1effc;border-bottom:1px solid #e1effc;background-color:#fff;border-radius:12px;box-shadow:0 20px 20px #ccc" role="presentation">
        <tr style="border-collapse:collapse">
            <td align="center" class="es-m-txt-l" style="padding:0;margin:0;padding-top:30px;padding-left:30px;padding-right:30px">
                <h2 style="margin:0;line-height:34px;mso-line-height-rule:exactly;font-family:'Roboto Condensed','Arial Narrow',Arial,sans-serif;font-size:28px;font-style:normal;font-weight:normal;color:#151d41">
                    Notificación de nueva solicitud
                </h2>
            </td>
        </tr>
        <tr style="border-collapse:collapse">
            <td align="left" style="margin:0;padding-top:15px;padding-bottom:30px;padding-left:30px;padding-right:30px">
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Hola.
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <br />
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    El cliente
                    <strong> {{$item->user->company->name}}</strong>
                    ha generado una nueva solicitud de
                    <strong>{{$item->type_service}}</strong>.
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <br />
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <strong>Datos del evaluado:</strong>
                    <br />
                    Nombre: {{$item->name_of_the_evaluated}}
                    <br />
                    Cédula: {{$item->identification_number}}
                    <br />
                    <small>Para más detalles gestione la solicitud en la lista.</small>
                    <br />
                    <br />
                    <strong>Comentarios del cliente:</strong>
                    {{$item->customer_comment}}
                    <br />
                    <br />
                    <strong>Información adicional:</strong>
                    <br />
                    Código de solicitud: {{$item->code}}
                    <br />
                    Fecha de solicitud: {{$item->created_at}}
                    <br />
                </p>
            </td>
        </tr>
        <tr style="border-collapse:collapse">
            <td align="center" style="padding:0;margin:0;padding-bottom:30px">
                <span class="es-button-border" style="border-style:solid;border-color:#2f80ed;background:#e1effc;border-width:0 0 2px 0;display:inline-block;border-radius:12px;width:auto">
                    <a
                        href="{{route('operador.unattended')}}"
                        class="es-button es-button-1"
                        target="_blank"
                        style="mso-style-priority:100!important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;color:#2f80ed;font-size:16px;border-style:solid;border-color:#e1effc;border-width:10px 25px;display:inline-block;background:#e1effc;border-radius:12px;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;font-weight:normal;font-style:normal;line-height:19px;width:auto;text-align:center"
                    >
                        Gestionar solicitud
                    </a>
                </span>
            </td>
        </tr>
    </table>

</x-email-layout>
