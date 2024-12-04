<x-email-layout>
    <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" style="mso-table-lspace:0;mso-table-rspace:0;border-collapse:separate;border-spacing:0;border-left:1px solid #e1effc;border-right:1px solid #e1effc;border-top:1px solid #e1effc;border-bottom:1px solid #e1effc;background-color:#fff;border-radius:12px;box-shadow:0 20px 20px #ccc" role="presentation">
        <tr style="border-collapse:collapse">
            <td align="center" class="es-m-txt-l" style="padding:0;margin:0;padding-top:30px;padding-left:30px;padding-right:30px;padding-bottom:20px">
                <h2 style="margin:0;line-height:34px;mso-line-height-rule:exactly;font-family:'Roboto Condensed','Arial Narrow',Arial,sans-serif;font-size:28px;font-style:normal;font-weight:400;color:#151d41">
                    ¡Resultado de su solicitud!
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
                    La solicitud de
                    <strong>{{$item->type_service}}</strong> del evaluado
                    <strong>{{$item->name_of_the_evaluated}}</strong>
                    identificado con la cédula
                    <strong>{{$item->identification_number}}</strong>, se ha realizado de forma exitosa.<br />
                    <br />
                    Se concluye el siguiente resultado:
                    <strong>
                        <span style="color:#00f">
                            {{$item->result}}
                        </span>
                    </strong>
                    <strong>Informe de resultado:</strong>
                    <br>
                    <a href="{{route('ope.service-request.read-documents', ['base64' => base64_encode('code='.$item->code)])}}" target="_blank">
                    Descargar ahora
                    </a>
                    <br></br>
                    <strong>Comentarios: </strong>
                    <br>
                    {{$item->operador_to_customer_comment}}
                    <br />
                    <br />
                </p>
                <p style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <strong>Información adicional:</strong><br />
                    Código de solicitud: {{$item->code}}.<br />
                    Tipo de solicitud: {{$item->type_service}}. <br />
                    Fecha de modificación: {{now()}}.<br />
                    <br />
                    <small>Gracias por confiar en Proderi.</small>
                </p>
            </td>
        </tr>
    </table>

</x-email-layout>
