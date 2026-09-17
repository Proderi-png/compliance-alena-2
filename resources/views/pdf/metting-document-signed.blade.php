<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Acta de Reunión - {{ $mettingDocument->code }}</title>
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

        .signatures-section {
            margin-top: 15px;
            page-break-before: always;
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

        .signature-box {
            border: 1px solid #003E72;
            border-radius: 8px;
            padding: 8px;
            margin: 8px 0 5px 0;
            text-align: center;
            page-break-inside: avoid;
        }

        /* Clase para salto de página cada 4 firmas */
        .page-break-before {
            page-break-before: always !important;
        }

        .signature-line {
            border-top: 1.5px solid #003E72;
            margin: 20px auto 5px auto;
            width: 200px;
        }

        .signature-name {
            font-weight: bold;
            font-size: 9pt;
            margin: 2px 0;
            line-height: 1.2;
        }

        .signature-info {
            font-size: 7pt;
            color: #64748b;
            margin: 1px 0;
            line-height: 1.2;
        }

        .status-badge {
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 6.5pt;
            font-weight: bold;
            display: inline-block;
        }

        .status-approved {
            background-color: #10b981;
            color: white;
        }

        .status-rejected {
            background-color: #ef4444;
            color: white;
        }

        .completion-badge {
            background-color: #10b981;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            text-align: center;
            font-size: 9pt;
            font-weight: bold;
            margin: 8px 0;
        }

        .draft-badge {
            background-color: #f59e0b;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            text-align: center;
            font-size: 9pt;
            font-weight: bold;
            margin: 8px 0;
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
            <h1>ACTA DE REUNIÓN</h1>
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
            <div class="footer-line">Documento generado automáticamente por el Sistema de Gestión de Actas</div>
            <div>© {{ date('Y') }} {{ $isAcoficum ? 'ACOFICUM' : 'PRODERI S.A.S.' }} - Todos los derechos reservados</div>
            <div>Este documento contiene información confidencial y está protegido por las leyes de propiedad intelectual</div>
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

    {{-- Badge de completado --}}
    @if($mettingDocument->status_id == 3)
    <div class="completion-badge">
        ✓ ACTA COMPLETADA - TODAS LAS FIRMAS RECOPILADAS
    </div>
    @else
    @php
        $totalAssistantsBadge = $mettingDocument->assistants->count();
        $signedCountBadge = $mettingDocument->assistants
            ->filter(fn($a) => $a->pivot->approved === 1)
            ->count();
    @endphp
    <div class="draft-badge">
        BORRADOR - PENDIENTE DE FIRMAS ({{ $signedCountBadge }} de {{ $totalAssistantsBadge }})
    </div>
    @endif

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

    {{-- 7. PARTICIPANTES Y FIRMAS --}}
    <div class="signatures-section">
        <div class="section-title">7. PARTICIPANTES Y FIRMAS</div>

        <p style="margin: 6px 0; font-size: 8pt;">
            Los siguientes participantes han intervenido en esta reunión:
        </p>

        @foreach ($mettingDocument->assistants as $index => $assistant)
        <div class="signature-box{{ ($index > 0 && $index % 4 == 0) ? ' page-break-before' : '' }}">
            <div class="signature-name">{{ $assistant->fullname }}</div>
            <div class="signature-info">{{ $assistant->position ?? 'N/A' }}</div>
            <div class="signature-info">{{ $assistant->email }}</div>

            @if ($assistant->pivot->approved === 1)
                <div class="signature-line"></div>
                <div style="margin-top: 8px;">
                    <span class="status-badge status-approved">✓ FIRMADO DIGITALMENTE</span>
                </div>
                <div class="signature-info" style="margin-top: 6px;">
                    <strong>Fecha de firma:</strong>
                    {{ $assistant->pivot->approval_date ? \Carbon\Carbon::parse($assistant->pivot->approval_date)->format('d/m/Y H:i:s') : 'N/A' }}
                </div>
                <div class="signature-info">
                    <strong>IP:</strong> {{ $assistant->pivot->ip_address ?? 'N/A' }} |
                    <strong>Dispositivo:</strong> {{ $assistant->pivot->device ?? 'N/A' }}
                </div>
                @if($assistant->pivot->comment)
                <div class="signature-info" style="margin-top: 4px; font-style: italic;">
                    <strong>Comentario:</strong> "{{ $assistant->pivot->comment }}"
                </div>
                @endif
            @elseif($assistant->pivot->approved === 0)
                <div style="margin-top: 8px;">
                    <span class="status-badge status-rejected">✗ RECHAZADO</span>
                </div>
                <div class="signature-info" style="margin-top: 6px;">
                    <strong>Fecha de rechazo:</strong>
                    {{ $assistant->pivot->approval_date ? \Carbon\Carbon::parse($assistant->pivot->approval_date)->format('d/m/Y H:i:s') : 'N/A' }}
                </div>
                @if($assistant->pivot->comment)
                <div class="signature-info" style="margin-top: 4px; font-style: italic;">
                    <strong>Motivo:</strong> "{{ $assistant->pivot->comment }}"
                </div>
                @endif
            @else
                <div class="signature-line" style="border-top: 1px dashed #0066cc; opacity: 0.4;"></div>
                <div style="margin-top: 8px; color: #94a3b8;">
                    <em>Firma pendiente</em>
                </div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Información de Seguridad --}}
    <div class="section" style="margin-top: 20px;">
        <div class="section-title">8. INFORMACIÓN DE SEGURIDAD Y AUTENTICIDAD</div>
        <div class="info-box">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Método de Firma:</div>
                    <div class="info-value">Firma Digital con Token Encriptado</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Sistema de Validación:</div>
                    <div class="info-value">IP, Navegador y Dispositivo registrados</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha de Generación:</div>
                    <div class="info-value">{{ now()->format('d/m/Y H:i:s') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Generado por:</div>
                    <div class="info-value">Sistema de Gestión de Actas - {{ $isAcoficum ? 'ACOFICUM' : 'PRODERI S.A.S' }}</div>
                </div>
            </div>
        </div>
    </div>

    </div> {{-- Fin del contenido --}}
</body>
</html>
