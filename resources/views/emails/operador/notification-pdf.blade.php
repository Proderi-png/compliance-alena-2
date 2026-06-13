<table width="100%" cellspacing="0" cellpadding="8"
    style="font-family: Arial, sans-serif; border: 1px solid #000; border-collapse: collapse;">
    <tr>
        <td colspan="2"
            style="text-align: center; font-weight: bold; font-size: 18px; padding: 10px 0 15px 0; border-bottom: none;">
            CONCEPTO DEBIDA DILIGENCIA</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: left; padding: 25px 100px;">Barranquilla, {{$date}}</td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 25px 80px;">
            Asunto: <strong>Concepto Debida Diligencia</strong>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 8px 80px; text-align: justify; line-height: 1.5;">
            De acuerdo con la debida diligencia realizada en la plataforma VIXOR, en la
            cual se verifica la información general, su documentación y sus antecedentes
            relacionados con aspectos judiciales, penales, listas vinculantes, listas restrictivas,
            contrataciones con el Estado, listas PEPS nacionales e internacionales, noticias
            reputacionales, situaciones frente a órganos de control del Estado Colombiano y
            sus actividades comerciales, se concluye que:
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 18px 80px; line-height: 1.5;">
            <strong>{{strtoupper($item->name_of_the_evaluated)}}</strong> Identificado con
            <strong>{{strtoupper($item->type_document)}}</strong>. <strong>{{$item->identification_number}}</strong>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 18px 80px; text-align: justify; line-height: 1.5;">
            Verificado por solicitud realizada el día <strong>{{$date}}</strong>, no presenta a la fecha
            investigaciones ni condenas relacionadas con delitos fuentes del Lavado de
            Activos, Financiamiento del Terrorismo, Financiamiento de la Poliferación de Armas
            de Destrucción Masiva, ni Corrupción y Soborno Transnacional.
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 18px 80px;text-align: justify; line-height: 1.5">
            @if(!empty($observations ?? ''))
                {{ $observations }}
            @endif
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 18px 80px;"><strong>No. Consulta:</strong> #C{{ $consult_number ?? 'No definido' }}.</td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 18px 80px;">
            <strong>¿Es PEP? (Persona Expuesta Políticamente):</strong>
            <span style="font-weight: bold; color: {{ ($is_pep ?? 'No') === 'Sí' ? '#FF0000' : '#008000' }};">
                {{ $is_pep ?? 'No' }}
            </span>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center; font-weight: bold; padding: 50px 80px;">
            Por lo tanto, se emite el concepto <br><span style="text-transform: uppercase;">{{$item->result}}</span>.
            <br>
            <br>
            <br>
            <br>
            <br>
        </td>
    </tr>
    @if(!empty($operator) && $operator->profile)
    <tr>
        <td colspan="2" style="padding: 40px 80px 30px 80px; text-align: center;">
            @if($signatureBase64)
                <img src="data:{{ $signatureMime }};base64,{{ $signatureBase64 }}"
                     style="max-height: 80px; max-width: 220px; display: block; margin: 0 auto 10px auto;">
            @endif
            <div style="border-top: 1px solid #000; width: 220px; margin: 0 auto 8px auto;"></div>
            <strong>{{ $operator->name }} {{ $operator->lastname }}</strong><br>
            <span>{{ $operator->profile->workstation ?? '' }}</span>
        </td>
    </tr>
    @endif
</table>
