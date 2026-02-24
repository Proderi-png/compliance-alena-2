<x-email-layout>
    <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff"
        style="mso-table-lspace:0;mso-table-rspace:0;border-collapse:separate;border-spacing:0;border-left:1px solid #e1effc;border-right:1px solid #e1effc;border-top:1px solid #e1effc;border-bottom:1px solid #e1effc;background-color:#fff;border-radius:12px;box-shadow:0 20px 20px #ccc"
        role="presentation">
        <tr style="border-collapse:collapse">
            <td align="center" class="es-m-txt-l"
                style="padding:0;margin:0;padding-top:30px;padding-left:30px;padding-right:30px;padding-bottom:20px">
                <h2
                    style="margin:0;line-height:34px;mso-line-height-rule:exactly;font-family:'Roboto Condensed','Arial Narrow',Arial,sans-serif;font-size:28px;font-style:normal;font-weight:400;color:#151d41">
                    CONCEPTO DEBIDA DILIGENCIA
                </h2>
            </td>
        </tr>
        <tr style="border-collapse:collapse">
            <td align="left" style="margin:0;padding-top:15px;padding-bottom:30px;padding-left:30px;padding-right:30px">
                <p
                    style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Barranquilla, {{$date}}.
                </p>
                <p
                    style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <br />
                </p>


                <p
                    style="text-align: justify;margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    De acuerdo con la debida diligencia realizada en la plataforma VIXOR, en la cuales se verifica la
                    información general, su documentación y sus antecedentes relacionados en las listas relacionadas con
                    aspectos judiciales, penales, listas vinculantes, listas restrictivas, contrataciones con el Estado,
                    listas PEPS nacionales e internacionales, noticias reputacionales, situaciones frente a órganos de
                    control del Estado Colombiano y sus actividades comerciales, se concluye que:</p><br />
                <br />
                <p
                    style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <strong>{{$item->name_of_the_evaluated}}</strong> identificado con {{$item->type_document}}<strong>
                        {{$item->identification_number}}</strong>
                    <br>
                    <br>
                </p>
                <p style="text-align: justify;margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    Verificado por solicitud realizada el día <strong>{{ $date }}</strong>,
                    {{ $comment }}
                    @if($observations)
                        <br>
                        {{ $observations }}
                        <br>
                    @endif
                </p>
                <p
                    style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <strong>No. Consulta: #C</strong>{{$number_queries}}
                </p>
                <br>
                <p
                    style="margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    <strong>¿Es PEP? (Persona Expuesta Políticamente):</strong>
                    <span style="font-weight: bold; @if($is_pep === 'Sí') color: #FF0000; @else color: #008000; @endif">
                        {{$is_pep ?? 'No definido'}}
                    </span>
                </p>
                <br>
                <p
                    style="text-align: center;margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto,'helvetica neue',helvetica,arial,sans-serif;line-height:24px;color:#6c7083;font-size:16px">
                    por lo tanto, se emite el concepto <strong
                        style="color: {{ $color ?? '#000000' }}">{{$item->result}} <br><br></strong>
                    <br>
                <p style="text-align: center; margin-top: 20px;">
                    <a href="{{ route('ope.service-request.read-documents', ['base64' => base64_encode('code=' . $item->code)]) }}"
                        target="_blank"
                        style="display: inline-block; background-color: #007BFF; color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold;">
                        Descargar Informe
                    </a>
                </p>
                <br>
                </p>
            </td>
        </tr>
    </table>
</x-email-layout>
