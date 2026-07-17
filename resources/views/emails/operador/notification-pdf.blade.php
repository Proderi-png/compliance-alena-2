<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; margin: 0; padding: 0; }
    </style>
</head>
<body>
<table width="100%" cellspacing="0" cellpadding="8"
    style="border: 1px solid #000; border-collapse: collapse;">
    <tr>
        <td colspan="2"
            style="text-align: center; font-weight: bold; font-size: 15px; padding: 16px 0 16px 0;">
            CONCEPTO DEBIDA DILIGENCIA</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: left; padding: 20px 100px 8px 100px;">Barranquilla, {{$date}}</td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 8px 80px 16px 80px;">
            Asunto: <strong>Concepto Debida Diligencia</strong>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 10px 80px; text-align: justify; line-height: 1.6;">
            De acuerdo con la debida diligencia realizada en la plataforma VIXOR, en la
            cual se verifica la información general, su documentación y sus antecedentes
            relacionados con aspectos judiciales, penales, listas vinculantes, listas restrictivas,
            contrataciones con el Estado, listas PEPS nacionales e internacionales, noticias
            reputacionales, situaciones frente a órganos de control del Estado Colombiano y
            sus actividades comerciales, se concluye que:
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 14px 80px; line-height: 1.6;">
            <strong>{{strtoupper($item->name_of_the_evaluated)}}</strong> Identificado con
            <strong>{{strtoupper($item->type_document)}}</strong>. <strong>{{$item->identification_number}}</strong>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 10px 80px; text-align: justify; line-height: 1.6;">
            @if(strtolower($item->result) == 'favorable'|| strtolower($item->result) == 'favorable con observación')
                Verificado por solicitud realizada el día <strong>{{$date}}</strong>, no presenta a la fecha
                investigaciones ni condenas relacionadas con delitos fuentes del Lavado de
                Activos, Financiamiento del Terrorismo, Financiamiento de la Proliferación de Armas
                de Destrucción Masiva, ni Corrupción y Soborno Transnacional.
            @else
                Verificado por solicitud realizada el día <strong>{{$date}}</strong>,
                <strong>PRESENTA A LA FECHA</strong> registros, investigaciones, alertas o coincidencias
                vinculadas a delitos fuentes del Lavado de Activos, Financiamiento del Terrorismo,
                Financiamiento de la Proliferación de Armas de Destrucción Masiva, o Corrupción y
                Soborno Transnacional.
            @endif
        </td>
    </tr>
    @if(!empty($observations))
    <tr>
        <td colspan="2" style="padding: 10px 80px; text-align: justify; line-height: 1.6;">
            {{ $observations ?? 'No hay observaciones adicionales.' }}
        </td>
    </tr>
    @endif
    @if(!empty($comentarios))
    <tr>
        <td colspan="2" style="padding: 10px 80px; text-align: justify; line-height: 1.6;">
            {{ $comentarios ?? 'No hay observaciones adicionales.' }}
        </td>
    </tr>
    @endif
    <tr>
        <td colspan="2" style="padding: 10px 80px;"><strong>No. Consulta:</strong> #C{{ $consult_number ?? 'No definido' }}.</td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 10px 80px;">
            <strong>¿Es PEP? (Persona Expuesta Políticamente):</strong>
            <span style="font-weight: bold; color: {{ ($is_pep ?? 'No') === 'Sí' ? '#FF0000' : '#008000' }};">
                {{ $is_pep ?? 'No' }}
            </span>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center; font-weight: bold; padding: 90px 80px 70px 80px;">
            Por lo tanto, se emite el concepto<br>
            <span style="text-transform: uppercase; color: {{ $item->result === 'Favorable' ? '#008000' : ($item->result === 'Desfavorable' ? '#FF0000' : '#FFA500') }};">{{$item->result}}</span>.
        </td>
    </tr>
    @if(!empty($operator))
    <tr>
        <td colspan="2" style="padding: 30px 80px 60px 80px; text-align: center;">
            @if($signatureBase64)
                <img src="data:{{ $signatureMime }};base64,{{ $signatureBase64 }}"
                     style="max-height: 60px; max-width: 180px; display: block; margin: 0 auto 10px auto;">
            @endif
            <div style="border-top: 1px solid #000; width: 210px; margin: 0 auto 8px auto;"></div>
            <strong>{{ $operator->name }} {{ $operator->lastname }}</strong><br>
            <span>{{ $operator->profile->workstation ?? '' }}</span>
        </td>
    </tr>
    @endif
</table>
</body>
</html>
