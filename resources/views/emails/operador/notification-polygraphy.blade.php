<x-email-layout>
    <table bgcolor="#ffffff" class="es-content-body" align="center" cellpadding="0" cellspacing="0" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;width:600px">
        <tr>
        <td align="left" style="Margin:0;padding-bottom:10px;padding-top:20px;padding-left:20px;padding-right:20px;border-radius:10px 10px 0px 0px">
            <table cellpadding="0" cellspacing="0" width="100%" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                <tr>
                    <td align="center" valign="top" style="padding:0;Margin:0;width:560px">
                        <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                            <tr>
                            <td align="center"
                                style="padding:0;Margin:0;padding-top:10px;padding-bottom:10px;font-size:0px"><img
                                class="adapt-img" src="https://proderi.com/correo/images/Calendario.png" alt
                                style="display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic"
                                width="400" height="300"></td>
                            </tr>
                            <tr>
                            <td align="center" class="es-m-txt-c"
                                style="padding:0;Margin:0;padding-bottom:5px;padding-top:20px">
                                <h1
                                style="Margin:0;line-height:55px;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-size:46px;font-style:normal;font-weight:bold;color:#333333">
                                Servicio de  {{$item->type_service}}</h1>
                            </td>
                            </tr>
                            <tr>
                            <td align="center" style="padding:0;Margin:0">
                                <p
                                style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:23px;color:#6c7083;font-size:15px">
                                Hola {{$item->provider_polygraphy->name}}, confirmo prueba
                                {{$item->polygraphRequest?->type_of_test}} para el día {{$item->date_of_polygraphy}}.</p>
                                <br>
                                <br>
                                <p
                                    style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:23px;color:#6c7083;font-size:15px;text-align: left">
                                    Empresa: {{$item->user->company->name}} <br>
                                    Cargo: {{$item->workstation}} <br>
                                    Nombre: {{$item->name_of_the_evaluated}} <br>
                                    Numero de documento: {{$item->identification_number}} <br>
                                    Tel: {{$item->phone_1}} - {{$item->phone_2}} <br> <br>
                                    Observación: {{$item->operador_to_supplier_comment}} <br> <br>
                                    Adjunto envío formato a utilizar y anexos. 
                                    @if($item->formats)
                                        @foreach ($item->formats as $format)
                                            <a href="{{route('ope.documents.formats',["base64" => base64_encode($format)])}}" target="_blank" rel="noopener noreferrer">Formatos</a>
                                        @endforeach
                                    @else
                                        @foreach ($item->user->company->formats as $format)
                                            <a href="{{route('ope.documents.formats',["base64" => base64_encode($format)])}}" target="_blank" rel="noopener noreferrer">Formatos</a>
                                        @endforeach
                                    @endif

                                    <br> <br>
                                    una vez terminado el servicio por favor darle en el boton "terminado" para cargar documento:
                                </p>
                            </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
        </tr>
        <tr>
        <td align="left"
            style="padding:0;Margin:0;padding-bottom:10px;padding-left:20px;padding-right:20px;border-radius:0px 0px 10px 10px">
            <!--[if mso]><table style="width:560px" cellpadding="0" cellspacing="0"><tr><td style="width:270px" valign="top"><![endif]-->
            <table cellpadding="0" cellspacing="0" align="left" class="es-left"
            style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left">
            <tr>
                <td align="center" valign="top" style="padding:0;Margin:0;width:270px">
                <table cellpadding="0" cellspacing="0" width="100%" role="presentation"
                    style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                    <tr>
                    <td align="center" style="padding:0;Margin:0;padding-bottom:10px;padding-top:15px"><span
                        class="es-button-border"
                        style="border-style:solid;border-color:#2f80ed;background:#e1effc;border-width:2px;display:block;border-radius:5px;width:auto"><a
                            href="{{route('ope.service-request.send-comments',['base64' => base64_encode("code=".$item->code."&respuesta=Terminado&servicio=poligrafia")])}}" class="es-button es-button-1621619122263" target="_blank"
                            style="mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;color:#2f80ed;font-size:20px;border-style:solid;border-color:#e1effc;border-width:10px 30px;display:block;background:#e1effc;border-radius:5px;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:normal;font-style:normal;line-height:24px;width:auto;text-align:center">Servicio Terminado</a></span>
                    </td>
                    </tr>
                </table>
                </td>
            </tr>
            </table>
            <!--[if mso]></td><td style="width:20px"></td><td style="width:270px" valign="top"><![endif]-->
            <table cellpadding="0" cellspacing="0" class="es-right" align="right"
            style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right">
            <tr>
                <td align="left" style="padding:0;Margin:0;width:270px">
                <table cellpadding="0" cellspacing="0" width="100%" role="presentation"
                    style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                    <tr>
                    <td align="center" style="padding:0;Margin:0;padding-bottom:10px;padding-top:15px"><span
                        class="es-button-border"
                        style="border-style:solid;border-color:#e06666;background:#ffffff;border-width:2px;display:block;border-radius:5px;width:auto"><a
                            href="{{route('ope.service-request.send-comments',['base64' => base64_encode("code=".$item->code."&respuesta=Cancelado&servicio=poligrafia")])}}" class="es-button es-button-1621619122267" target="_blank"
                            style="mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;color:#e06666;font-size:20px;border-style:solid;border-color:#ffffff;border-width:10px 30px;display:block;background:#ffffff;border-radius:5px;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:normal;font-style:normal;line-height:24px;width:auto;text-align:center">Servicio Cancelado</a></span>
                    </td>
                    </tr>
                </table>
                </td>
            </tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td>
        </tr>
    </table>
</x-email-layout>
