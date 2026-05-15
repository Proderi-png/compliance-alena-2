<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acta de Reunión Firmada</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    {{-- Logo Header --}}
    <div style="text-align: center; padding: 20px 0; margin-bottom: 20px;">
        <img src="{{ asset('img/Logo Alena - 1.svg') }}" alt="Logo Compliance Alena" style="max-width: 200px; height: auto;">
    </div>

    <div style="background-color: #f8f9fa; border-radius: 10px; padding: 30px; margin-bottom: 20px;">
        <h1 style="color: #2563eb; margin-top: 0;">Acta de Reunión Completada</h1>

        <p style="font-size: 16px; margin-bottom: 20px;">
            Estimado participante,
        </p>

        <p style="font-size: 16px; margin-bottom: 20px;">
            Nos complace informarle que el acta de reunión <strong>{{ $mettingDocument->name }}</strong>
            ha sido completada con todas las firmas requeridas.
        </p>

        <div style="background-color: #ffffff; border-left: 4px solid #10b981; padding: 20px; margin: 20px 0; border-radius: 5px;">
            <h3 style="color: #10b981; margin-top: 0;">📋 Información del Acta</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; width: 120px;">Nombre:</td>
                    <td style="padding: 8px 0;">{{ $mettingDocument->name }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Código:</td>
                    <td style="padding: 8px 0;">{{ $mettingDocument->code }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Cliente:</td>
                    <td style="padding: 8px 0;">{{ $mettingDocument->company->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Fecha:</td>
                    <td style="padding: 8px 0;">{{ $mettingDocument->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Estado:</td>
                    <td style="padding: 8px 0;">
                        <span style="background-color: #10b981; color: white; padding: 4px 12px; border-radius: 12px; font-size: 14px;">
                            ✓ Completado
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        <p style="font-size: 16px; margin-bottom: 20px;">
            Adjunto encontrará el documento PDF con el acta firmada y toda la información de los participantes.
        </p>

        <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; border-radius: 5px;">
            <p style="margin: 0; font-size: 14px;">
                <strong>📎 Archivo adjunto:</strong> Acta_{{ $mettingDocument->code }}.pdf
            </p>
        </div>

        <p style="font-size: 14px; color: #6b7280; margin-top: 30px;">
            Este correo ha sido generado automáticamente. Por favor, conserve este documento para sus registros.
        </p>
    </div>

    <div style="text-align: center; color: #9ca3af; font-size: 12px; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
        <p>© {{ date('Y') }} {{ $isAcoficum ? 'ACOFICUM' : 'PRODERI S.A.S.' }} - Sistema de Gestión de Actas</p>
        <p>Este es un correo automático, por favor no responder.</p>
    </div>
</body>
</html>
