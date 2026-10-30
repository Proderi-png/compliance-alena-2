<x-email-layout>
    <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" style="mso-table-lspace:0;mso-table-rspace:0;border-collapse:separate;border-spacing:0;border:1px solid #e1effc;background-color:#fff;border-radius:12px;box-shadow:0 20px 20px #ccc" role="presentation">
        <tr style="border-collapse:collapse">
            <td align="center" style="padding:0;margin:0;padding-top:30px;padding-left:30px;padding-right:30px">
                <h2 style="margin:0;line-height:34px;font-family:'Roboto Condensed','Arial Narrow',Arial,sans-serif;font-size:28px;font-weight:normal;color:#151d41">
                    Documentos adicionales recibidos
                </h2>
            </td>
        </tr>
        <tr style="border-collapse:collapse">
            <td align="left" style="margin:0;padding:35px 30px 30px 30px">
                <p style="margin:0;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    El cliente adjuntó los documentos adicionales de la solicitud de
                    <strong>{{$item->type_service}}</strong> del evaluado <strong>{{$item->name_of_the_evaluated}}</strong>
                    (identificación: <strong>{{$item->identification_number}}</strong>).
                </p>
                <p style="margin:0;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Código de solicitud: {{$item->code}}
                </p>
                <p style="margin:0;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Puede consultarlos en "Información Relevante" de la solicitud, en Archivos Adjuntos.
                </p>
            </td>
        </tr>
    </table>
</x-email-layout>
