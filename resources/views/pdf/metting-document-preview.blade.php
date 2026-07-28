<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Vista Previa - Acta de Reunión - {{ $mettingDocument->code }}</title>
    <style>
        @page {
            size: A4;
            margin: 200px 50px 120px 50px;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.2;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Header fijo en todas las páginas */
        .header {
            position: fixed;
            top: -180px;
            left: 0;
            right: 0;
            height: 160px;
            background: white;
            padding: 15px 50px 15px 50px;
            z-index: 1000;
        }

        .header-logo {
            text-align: center;
            margin-bottom: 8px;
        }

        .header-logo img {
            max-width: 200px;
            height: auto;
        }

        .header-title {
            text-align: center;
        }

        .header h1 {
            color: #003E72;
            font-size: 16pt;
            margin: 0 0 4px 0;
            font-weight: bold;
        }

        .header h2 {
            color: #64748b;
            font-size: 10pt;
            margin: 0 0 4px 0;
            font-weight: normal;
        }

        .header-code {
            text-align: center;
            margin: 4px 0 12px 0;
            font-size: 8pt;
            color: #64748b;
        }

        /* Línea separadora del header */
        .header-separator {
            position: fixed;
            top: -20px;
            left: 50px;
            right: 50px;
            height: 0;
            border-top: 2px solid #003E72;
            z-index: 999;
        }

        /* Footer fijo en todas las páginas */
        .footer {
            position: fixed;
            bottom: -100px;
            left: 0;
            right: 0;
            height: 80px;
            background: white;
            border-top: 2px solid #003E72;
            padding: 12px 50px;
            font-size: 7pt;
            color: #64748b;
            text-align: center;
        }

        .footer-content {
            margin-top: 5px;
        }

        .footer-line {
            font-weight: bold;
            margin-bottom: 3px;
        }

        /* Numeración de páginas */
        .page-number {
            font-size: 7pt;
            color: #64748b;
            font-weight: bold;
        }

        /* Contenido principal */
        .content {
            margin-top: 20px;
        }

        .section {
            margin: 10px 0;
            page-break-inside: avoid;
        }

        .section-title {
            color: #003E72;
            font-size: 10pt;
            font-weight: bold;
            margin: 10px 0 6px 0;
            padding-bottom: 4px;
            border-bottom: 1px solid #e5e7eb;
            page-break-after: avoid;
        }

        .info-box {
            border: 1px solid #003E72;
            border-radius: 8px;
            padding: 8px;
            margin: 6px 0;
            background-color: #f8f9fa;
            page-break-inside: avoid;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin: 0;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: bold;
            padding: 3px 12px 3px 0;
            width: 150px;
            vertical-align: top;
            font-size: 8pt;
            color: #003E72;
        }

        .info-value {
            display: table-cell;
            padding: 3px 0;
            vertical-align: top;
            font-size: 8pt;
        }

        .content-box {
            border: 1px solid #003E72;
            border-radius: 8px;
            background-color: #f8f9fa;
            padding: 8px;
            margin: 6px 0;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-size: 8pt;
            line-height: 1.3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        table th {
            background-color: #003E72;
            color: white;
            padding: 5px 4px;
            text-align: left;
            font-size: 7.5pt;
        }

        table td {
            padding: 4px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 7pt;
            line-height: 1.2;
        }

        table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .preview-banner {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 10pt;
            font-weight: bold;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .participant-box {
            border: 1px solid #003E72;
            border-radius: 8px;
            padding: 6px 8px;
            margin: 4px 0;
            background-color: #f8f9fa;
            page-break-inside: avoid;
        }

        .participant-name {
            font-weight: bold;
            font-size: 8.5pt;
            color: #003E72;
            margin-bottom: 2px;
        }

        .participant-info {
            font-size: 7pt;
            color: #64748b;
            margin: 1px 0;
        }
    </style>
</head>
<body>
    {{-- Header fijo --}}
    <div class="header">
        <div class="header-logo">
            @if($isAcoficum)
                <img src="{{ public_path('img/Logo_acoficum.png') }}" alt="ACOFICUM Logo">
            @else
                <img src="{{ public_path('img/LOGO PRODERI CON SLOGAN.png') }}" alt="PRODERI Logo">
            @endif
        </div>
        <div class="header-title">
            <h1>VISTA PREVIA - ACTA DE REUNIÓN</h1>
            <h2>{{ $mettingDocument->name }}</h2>
            <div class="header-code">
                Código: <strong>{{ $mettingDocument->code }}</strong>
            </div>
        </div>
    </div>

    {{-- Línea separadora del header --}}
    <div class="header-separator"></div>

    {{-- Footer fijo --}}
    <div class="footer">
        <div class="footer-content">
            <div class="footer-line">Documento de Vista Previa - Sistema de Gestión de Actas</div>
            <div>© {{ date('Y') }} {{ $isAcoficum ? 'ACOFICUM' : 'PRODERI S.A.S.' }} - Este documento es solo para revisión</div>
            <div style="color: #f59e0b;">IMPORTANTE: Este NO es el documento oficial. El acta final incluirá todas las firmas digitales.</div>
        </div>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $text = "Página {PAGE_NUM} de {PAGE_COUNT}";
            $size = 7;
            $font = $fontMetrics->getFont("DejaVu Sans");
            $width = $fontMetrics->get_text_width($text, $font, $size);
            $pageWidth = $pdf->get_width();
            $x = ($pageWidth - $width) / 2;
            $y = $pdf->get_height() - 105;
            $pdf->page_text($x, $y, $text, $font, $size, array(0.4, 0.45, 0.53));
        }
    </script>

    {{-- Contenido principal --}}
    <div class="content">

    {{-- Banner de Vista Previa --}}
    <div class="preview-banner">
        📋 VISTA PREVIA - Documento sin firmas para revisión
    </div>

    {{-- 1. INFORMACIÓN GENERAL --}}
    <div class="section">
        <div class="section-title">1. INFORMACIÓN GENERAL</div>
        <div class="info-box">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Cliente:</div>
                    <div class="info-value">{{ $mettingDocument->company->name ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha de Reunión:</div>
                    <div class="info-value">
                        {{ $mettingDocument->date ? \Carbon\Carbon::parse($mettingDocument->date)->format('d/m/Y') : 'N/A' }}
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Hora de Inicio:</div>
                    <div class="info-value">{{ $mettingDocument->date_start ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Hora de Finalización:</div>
                    <div class="info-value">{{ $mettingDocument->date_end ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Modalidad:</div>
                    <div class="info-value">{{ $mettingDocument->modality ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha de Creación:</div>
                    <div class="info-value">
                        {{ $mettingDocument->created_at?->format('d/m/Y H:i') ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. OBJETIVO --}}
    @if($mettingDocument->objective)
    <div class="section">
        <div class="section-title">2. OBJETIVO</div>
        <div class="content-box">{{ $mettingDocument->objective }}</div>
    </div>
    @endif

    {{-- 3. AGENDA / CRONOGRAMA DE TRABAJO --}}
    @if($mettingDocument->work_schedule)
    <div class="section">
        <div class="section-title">3. AGENDA / CRONOGRAMA DE TRABAJO</div>
        <div class="content-box">{{ $mettingDocument->work_schedule }}</div>
    </div>
    @endif

    {{-- 4. ACTIVIDADES REALIZADAS --}}
    @if($mettingDocument->performed_activities)
    <div class="section">
        <div class="section-title">4. ACTIVIDADES REALIZADAS</div>
        <div class="content-box">{{ $mettingDocument->performed_activities }}</div>
    </div>
    @endif

    {{-- 5. CONCLUSIONES Y COMPROMISOS --}}
    @if($mettingDocument->conclusions_and_commitments)
    <div class="section">
        <div class="section-title">5. CONCLUSIONES Y COMPROMISOS</div>
        <div class="content-box">{{ $mettingDocument->conclusions_and_commitments }}</div>
    </div>
    @endif

    {{-- 6. FOTOS DE EVIDENCIA --}}
    @if($mettingDocument->evidences->count())
    <div class="section" style="page-break-inside: avoid;">
        <div class="section-title">6. FOTOS DE EVIDENCIA</div>
        <div style="display: table; width: 100%;">
            @foreach($mettingDocument->evidences->chunk(2) as $row)
            <div style="display: table-row;">
                @foreach($row as $evidence)
                <div style="display: table-cell; width: 50%; padding: 4px;">
                    @if($evidence->base64)
                    <img src="{{ $evidence->base64 }}"
                        style="width: 100%; max-height: 240px; object-fit: cover; border: 1px solid #003E72; border-radius: 6px;">
                    @endif
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- 7. LISTA DE PARTICIPANTES --}}
    <div class="section">
        <div class="section-title">7. LISTA DE PARTICIPANTES</div>

        <p style="margin: 6px 0; font-size: 8pt; background-color: #fef3c7; padding: 6px; border-radius: 4px; border-left: 3px solid #f59e0b;">
            <strong>Nota:</strong> Los siguientes participantes recibirán una solicitud de firma digital. El acta final incluirá todas las firmas y será enviada una vez completado el proceso.
        </p>

        @foreach ($mettingDocument->assistants as $assistant)
        <div class="participant-box">
            <div class="participant-name">{{ $assistant->fullname }}</div>
            <div class="participant-info">
                <strong>Cargo:</strong> {{ $assistant->position ?? 'N/A' }}
            </div>
            <div class="participant-info">
                <strong>Email:</strong> {{ $assistant->email }}
            </div>
        </div>
        @endforeach
    </div>

    {{-- Información del Documento --}}
    <div class="section" style="margin-top: 20px;">
        <div class="section-title">8. INFORMACIÓN DEL DOCUMENTO</div>
        <div class="info-box">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Tipo de Documento:</div>
                    <div class="info-value">Vista Previa (Sin Firmas)</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha de Generación:</div>
                    <div class="info-value">{{ now()->format('d/m/Y H:i:s') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Generado por:</div>
                    <div class="info-value">Sistema de Gestión de Actas - {{ $isAcoficum ? 'ACOFICUM' : 'PRODERI S.A.S' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Próximos Pasos:</div>
                    <div class="info-value">Cada participante recibirá un correo con la solicitud de firma digital</div>
                </div>
            </div>
        </div>
    </div>

    </div> {{-- Fin del contenido --}}
</body>
</html>
