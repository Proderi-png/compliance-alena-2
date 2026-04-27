<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mantenimiento | Proderi - Prospectiva de Riesgos</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Imagen de fondo tecnológica con overlay oscuro para legibilidad */
            background:
                linear-gradient(rgba(10, 25, 47, 0.85), rgba(10, 25, 47, 0.95)),
                url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=1920');
            background-size: cover;
            background-position: center;
            color: #ffffff;
            overflow: hidden;
        }

        .container {
            text-align: center;
            padding: 2rem;
            max-width: 800px;
            z-index: 1;
        }

        .logo {
            max-width: 250px;
            margin-bottom: 3rem;
            filter: drop-shadow(0 4px 10px rgba(0,0,0,0.3));
        }

        .status-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 1.5rem;
            color: #4ade80; /* Color verde éxito/activo */
        }

        h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        p {
            font-size: 1.2rem;
            color: #cbd5e1;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Línea de progreso decorativa similar a la de tu web */
        .progress-bar-container {
            width: 150px;
            height: 4px;
            background: rgba(255,255,255,0.1);
            margin: 0 auto 2rem;
            position: relative;
            border-radius: 2px;
            overflow: hidden;
        }

        .progress-line {
            position: absolute;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, #fbbf24, #ef4444); /* Colores de tu línea en la web */
            animation: moveProgress 2s linear infinite;
        }

        @keyframes moveProgress {
            0% { left: -50%; }
            100% { left: 100%; }
        }

        .footer {
            position: absolute;
            bottom: 40px;
            width: 100%; /* Asegura que cubra todo el ancho para poder centrar */
            text-align: center; /* Centra el texto */
            font-size: 0.9rem;
            color: #64748b;
            left: 0; /* Asegura que empiece desde el borde izquierdo */
            padding: 0 20px; /* Evita que en móviles toque los bordes */
        }

        /* Responsive */
        @media (max-width: 600px) {
            h1 { font-size: 2rem; }
            p { font-size: 1rem; }
        }

        .text-link {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="container">
        <a href="https://proderi.com" target="_blank" rel="noopener noreferrer">
            <img src="https://proderi.com/wp-content/uploads/2024/06/cropped-LOGO-PRODERI-CON-SLOGAN-BLANCO-2-188x57.png" alt="Proderi Logo" class="logo">
        </a>

        <div>
            <span class="status-badge">Modo Mantenimiento</span>
        </div>

        <h1>Estamos Optimizando Nuestra Plataforma</h1>

        <div class="progress-bar-container">
            <div class="progress-line"></div>
        </div>

        <p>
            En <a href="https://proderi.com" target="_blank" rel="noopener noreferrer" class="text-link">Proderi</a>, trabajamos para ofrecerte las mejores soluciones en gestión de riesgos.
            Estamos realizando actualizaciones.<br> Volveremos muy pronto.
        </p>

    </div>

    <div class="footer">
        &copy; {{ date('Y') }} <a href="https://proderi.com" target="_blank" rel="noopener noreferrer" class="text-link">Proderi SAS</a> - Prospectiva de Riesgos. Todos los derechos reservados.
    </div>

</body>
</html>
