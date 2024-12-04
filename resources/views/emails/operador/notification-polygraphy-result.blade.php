<x-email-layout>
    <table cellpadding="0" cellspacing="0" width="100%" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
        <tr style="border-collapse:collapse">
            <td align="center" style="padding:0;Margin:0;width:600px">
                <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:separate;border-spacing:0px;border-left:1px solid #e1effc;border-right:1px solid #e1effc;border-top:1px solid #e1effc;border-bottom:1px solid #e1effc;background-color:#ffffff;border-radius:12px;box-shadow:0 20px 20px #cccccc" role="presentation">
                    <tr style="border-collapse:collapse">
                        <td align="center" class="es-m-txt-l" style="padding:0;Margin:0;padding-top:30px;padding-left:30px;padding-right:30px">
                            <h2 style="Margin:0;line-height:34px;mso-line-height-rule:exactly;font-family:'Roboto Condensed', 'Arial Narrow', Arial, sans-serif;font-size:28px;font-style:normal;font-weight:normal;color:#151D41">
                                Respuesta de servicio
                            </h2>
                        </td>
                    </tr>
                    <tr style="border-collapse:collapse">
                        <td align="left" style="Margin:0;padding-top:15px;padding-bottom:30px;padding-left:30px;padding-right:30px">
                            <p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto, 'helvetica neue', helvetica, arial, sans-serif;line-height:24px;color:#6C7083;font-size:16px">Hola, <b>Operaciones</b>.</p>
                            <p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto, 'helvetica neue', helvetica, arial, sans-serif;line-height:24px;color:#6C7083;font-size:16px">
                                <br />
                            </p>
                            <p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto, 'helvetica neue', helvetica, arial, sans-serif;line-height:24px;color:#6C7083;font-size:16px">
                                el poligrafista {{$item->provider_polygraphy->name}} respondio al servicio de {{$item->polygraphRequest?->type_of_test}} para la siguiente persona:
                            </p>
                            <p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto, 'helvetica neue', helvetica, arial, sans-serif;line-height:24px;color:#6C7083;font-size:16px">
                                <br />
                            </p>
                            <p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:roboto, 'helvetica neue', helvetica, arial, sans-serif;line-height:24px;color:#6C7083;font-size:16px">
                                <strong>Nombre Evaluado:</strong>
                                {{$item->name_of_the_evaluated}}
                                <br />
                                <strong>Cédula:</strong>
                                {{$item->identification_number}}
                                <br />
                                <strong>Cargo:</strong>
                                {{$item->workstation}}
                                <br />
                                <strong>Tipo de Prueba:</strong>
                                {{$item->polygraphRequest?->type_of_test}}
                                <br />
                                <strong>Teléfonos:</strong>
                                {{$item->phone_1}} - {{$item->phone_2}}
                                <br />
                                <strong>Observación del poligrafista:</strong>
                                {{$item->supplier_comment}}
                                <br />
                                <strong>estado:</strong>
                                {{$response}}
                                <br />
                                <a class="es-button es-button-1" target="_blank" href="{{route('ope.documents.formats',["base64" => base64_encode($item->supplier_result_document)])}}"> Informe del poligrafista </a>
                            </p>
                        </td>
                    </tr>
                    <tr style="border-collapse:collapse">
                        <td align="center" style="padding:0;Margin:0;padding-bottom:15px">
                            <span class="es-button-border" style="border-style:solid;border-color:#2F80ED;background:#E1EFFC;border-width:0px 0px 2px 0px;display:inline-block;border-radius:12px;width:auto">
                                <a
                                    href="{{route('operador.assigned')}}"
                                    class="es-button es-button-1"
                                    target="_blank"
                                    style="mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;color:#2F80ED;font-size:16px;border-style:solid;border-color:#E1EFFC;border-width:10px 25px;display:inline-block;background:#E1EFFC;border-radius:12px;font-family:roboto, 'helvetica neue', helvetica, arial, sans-serif;font-weight:normal;font-style:normal;line-height:19px;width:auto;text-align:center"
                                >
                                    Gestionar
                                </a>
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</x-email-layout>
