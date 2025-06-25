<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Bienvenido a Nuestro Sistema</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body style="margin:0;padding:0;background-color:#f0f0f0;font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="padding:30px 0;background-color:#f0f0f0;">
        <tr>
            <td align="center">

                <!-- CARD -->
                <table width="600" cellpadding="0" cellspacing="0" border="0"
                    style="background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.1);padding:0;">

                    <!-- HEADER -->
                    <tr>
                        <td align="center" style="background-color:#f7f7f7;padding:24px 0;">
                            <img src="{{ asset('img/Logo Alena - 1.svg') }}" alt="Logo"
                                style="width:250px;height:50px;" />
                        </td>
                    </tr>

                    <!-- CONTENIDO -->
                    <tr>
                        <td style="padding:40px 40px 30px 40px;">

                            <h2
                                style="margin:0 0 20px 0;font-size:20px;color:#003366;font-weight:bold;text-align:center;">
                                Bienvenido a Nuestro Sistema</h2>

                            <p style="margin:0 0 16px 0;font-size:16px;line-height:1.6;color:#333333;">
                                Estimado(a),
                            </p>

                            <p style="margin:0 0 16px 0;font-size:16px;line-height:1.6;color:#333333;">
                                Nos complace informarle que su cuenta ha sido creada exitosamente.
                            </p>

                            <p
                                style="margin:30px 0 30px 0;font-size:18px;line-height:1.6;color:#28a745;text-align:center;font-weight:bold;">
                                ¡Bienvenido a bordo!
                            </p>

                            <p style="margin:0 0 16px 0;font-size:16px;line-height:1.6;color:#333333;">
                                A continuación, le proporcionamos sus credenciales de acceso:
                            </p>

                            <ul
                                style="margin:0 0 16px 0;padding-left:20px;font-size:16px;line-height:1.6;color:#333333;">
                                <li><strong>Email:</strong> {{ $email }}</li>
                                <li><strong>Contraseña:</strong> {{ $password }}</li>
                            </ul>

                            <p
                                style="margin:30px 0 30px 0;font-size:18px;line-height:1.6;text-align:center;font-weight:bold;">
                                <strong>Por favor, cambie su contraseña después de iniciar sesión.</strong>
                            </p>

                            <p style="margin:0 0 16px 0;font-size:16px;line-height:1.6;color:#333333;">
                                Para cualquier inquietud adicional, puede comunicarse con nuestro equipo de soporte.
                            </p>
                            <!-- BOTÓN DE ACCESO -->
                            <p style="margin:40px 0 30px 0;text-align:center;">
                                <a href="https://compliance.proderi.com/login" target="_blank"
                                    style="display:inline-block;background-color:#003366;color:#ffffff;text-decoration:none;padding:14px 28px;border-radius:8px;font-size:16px;font-weight:bold;">
                                    Acceder al Sistema
                                </a>
                            </p>

                            <p
                                style="margin:0 0 16px 0;font-size:16px;line-height:1.6;color:#333333;text-align:center;">
                                Haga clic en el botón para ir directamente a la página principal del sistema.
                            </p>

                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td align="center" style="background-color:#f8f8f8;padding:20px;border-top:1px solid #dddddd;">
                            <p style="margin:0;font-size:12px;color:#999999;line-height:1.5;">
                                © 2024 Todos los derechos reservados.
                            </p>
                            <p style="margin:10px 0 0 0;font-size:12px;color:#999999;line-height:1.5;">
                                Este mensaje ha sido generado automáticamente, por favor no responda a este correo.
                            </p>
                        </td>
                    </tr>

                </table>
                <!-- FIN CARD -->
            </td>
        </tr>
    </table>
</body>

</html>
