<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Acta de Reunión - {{ $mettingDocument->code }}</title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #003E72;
            padding-bottom: 15px;
        }
        .header-logo {
            text-align: center;
            margin-bottom: 15px;
        }
        .header-logo img {
            max-width: 250px;
            height: auto;
        }
        .header h1 {
            color: #003E72;
            font-size: 18pt;
            margin: 0 0 8px 0;
        }
        .header h2 {
            color: #64748b;
            font-size: 12pt;
            margin: 0;
            font-weight: normal;
        }
        .section {
            margin: 15px 0;
            page-break-inside: avoid;
        }
        .section-title {
            color: #003E72;
            font-size: 11pt;
            font-weight: bold;
            margin: 15px 0 10px 0;
            padding-bottom: 5px;
        }
        .info-box {
            border: 1px solid #003E72;
            border-radius: 12px;
            padding: 12px;
            margin: 10px 0;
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
            padding: 5px 12px 5px 0;
            width: 160px;
            vertical-align: top;
            font-size: 8.5pt;
            color: #003E72;
        }
        .info-value {
            display: table-cell;
            padding: 5px 0;
            vertical-align: top;
            font-size: 8.5pt;
        }
        .content-box {
            border: 1px solid #003E72;
            border-radius: 12px;
            background-color: #f8f9fa;
            padding: 12px;
            margin: 10px 0;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-size: 8.5pt;
            line-height: 1.5;
        }
        .signatures-section {
            margin-top: 25px;
            page-break-before: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table th {
            background-color: #003E72;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 8pt;
        }
        table td {
            padding: 6px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 7.5pt;
        }
        table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .signature-box {
            border: 1px solid #003E72;
            border-radius: 12px;
            padding: 12px;
            margin: 15px 0 8px 0;
            text-align: center;
            page-break-inside: avoid;
        }
        .signature-line {
            border-top: 1.5px solid #003E72;
            margin: 30px auto 8px auto;
            width: 220px;
        }
        .signature-name {
            font-weight: bold;
            font-size: 10pt;
            margin: 4px 0;
        }
        .signature-info {
            font-size: 7.5pt;
            color: #64748b;
            margin: 2px 0;
        }
        .status-badge {
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 7pt;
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
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
            font-size: 7pt;
            color: #64748b;
            text-align: center;
        }
        .completion-badge {
            background-color: #10b981;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-align: center;
            font-size: 10pt;
            font-weight: bold;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    {{-- Logo en el encabezado --}}
    <div class="header-logo">
        <img src="{{ public_path('img/LOGO PRODERI CON SLOGAN.png') }}" alt="PRODERI Logo">
    </div>

    {{-- Encabezado --}}
    <div class="header">
        <h1>ACTA DE REUNIÓN</h1>
        <h2>{{ $mettingDocument->name }}</h2>
        <p style="margin: 8px 0 0 0; font-size: 8.5pt; color: #64748b;">
            Código: <strong>{{ $mettingDocument->code }}</strong>
        </p>
    </div>

    {{-- Badge de completado --}}
    @if($mettingDocument->status_id == 3)
    <div class="completion-badge">
        ✓ ACTA COMPLETADA - TODAS LAS FIRMAS RECOPILADAS
    </div>
    @endif

    {{-- 1. INFORMACIÓN GENERAL --}}
    <div class="section">
        <div class="section-title">• INFORMACIÓN GENERAL</div>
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
        <div class="section-title">• OBJETIVO</div>
        <div class="content-box">{{ $mettingDocument->objective }}</div>
    </div>
    @endif

    {{-- 3. AGENDA / CRONOGRAMA DE TRABAJO --}}
    @if($mettingDocument->work_schedule)
    <div class="section">
        <div class="section-title">• AGENDA / CRONOGRAMA DE TRABAJO</div>
        <div class="content-box">{{ $mettingDocument->work_schedule }}</div>
    </div>
    @endif

    {{-- 4. ACTIVIDADES REALIZADAS --}}
    @if($mettingDocument->performed_activities)
    <div class="section">
        <div class="section-title">• ACTIVIDADES REALIZADAS</div>
        <div class="content-box">{{ $mettingDocument->performed_activities }}</div>
    </div>
    @endif

    {{-- 5. CONCLUSIONES Y COMPROMISOS --}}
    @if($mettingDocument->conclusions_and_commitments)
    <div class="section">
        <div class="section-title">• CONCLUSIONES Y COMPROMISOS</div>
        <div class="content-box">{{ $mettingDocument->conclusions_and_commitments }}</div>
    </div>
    @endif

    {{-- 6. PARTICIPANTES Y FIRMAS --}}
    <div class="signatures-section">
        <div class="section-title">• PARTICIPANTES Y FIRMAS</div>

        <p style="margin: 8px 0; font-size: 8.5pt;">
            Los siguientes participantes han intervenido en esta reunión:
        </p>

        @foreach ($mettingDocument->assistants as $index => $assistant)
        <div class="signature-box">
            <div class="signature-name">{{ $assistant->fullname }}</div>
            <div class="signature-info">{{ $assistant->position ?? 'N/A' }}</div>
            <div class="signature-info">{{ $assistant->email }}</div>

            @if ($assistant->pivot->approved === 1)
                <div class="signature-line"></div>
                <div style="margin-top: 10px;">
                    <span class="status-badge status-approved">✓ FIRMADO DIGITALMENTE</span>
                </div>
                <div class="signature-info" style="margin-top: 8px;">
                    <strong>Fecha de firma:</strong>
                    {{ $assistant->pivot->approval_date ? \Carbon\Carbon::parse($assistant->pivot->approval_date)->format('d/m/Y H:i:s') : 'N/A' }}
                </div>
                <div class="signature-info">
                    <strong>IP:</strong> {{ $assistant->pivot->ip_address ?? 'N/A' }} |
                    <strong>Dispositivo:</strong> {{ $assistant->pivot->device ?? 'N/A' }}
                </div>
                @if($assistant->pivot->comment)
                <div class="signature-info" style="margin-top: 5px; font-style: italic;">
                    <strong>Comentario:</strong> "{{ $assistant->pivot->comment }}"
                </div>
                @endif
            @elseif($assistant->pivot->approved === 0)
                <div style="margin-top: 10px;">
                    <span class="status-badge status-rejected">✗ RECHAZADO</span>
                </div>
                <div class="signature-info" style="margin-top: 8px;">
                    <strong>Fecha de rechazo:</strong>
                    {{ $assistant->pivot->approval_date ? \Carbon\Carbon::parse($assistant->pivot->approval_date)->format('d/m/Y H:i:s') : 'N/A' }}
                </div>
                @if($assistant->pivot->comment)
                <div class="signature-info" style="margin-top: 5px; font-style: italic;">
                    <strong>Motivo:</strong> "{{ $assistant->pivot->comment }}"
                </div>
                @endif
            @else
                <div class="signature-line" style="border-top: 1px dashed #0066cc; opacity: 0.4;"></div>
                <div style="margin-top: 10px; color: #94a3b8;">
                    <em>Firma pendiente</em>
                </div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Información de Seguridad --}}
    <div class="section" style="margin-top: 30px;">
        <div class="section-title">• INFORMACIÓN DE SEGURIDAD Y AUTENTICIDAD</div>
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
                    <div class="info-value">Sistema de Gestión de Actas - PRODERI S.A.S</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>
            <strong>Documento generado automáticamente por el Sistema de Gestión de Actas</strong><br>
            © {{ date('Y') }} PRODERI S.A.S. - Todos los derechos reservados<br>
            Este documento contiene información confidencial y está protegido por las leyes de propiedad intelectual
        </p>
    </div>
</body>
</html>
