<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Instructivo en video de Debidas Diligencias para clientes.
 *
 * El archivo vive en resources/help (fuera de public/) y solo se sirve
 * con sesión iniciada y permisos.
 */
class HelpController extends Controller
{
    /** Página con el reproductor del video. */
    public function index(): View
    {
        return view('module.help.index');
    }

    /** Video del instructivo (admite Range para poder adelantar y retroceder). */
    public function video(): BinaryFileResponse
    {
        // Nombre fijo, nunca viene del usuario: sin riesgo de path traversal.
        $path = resource_path('help/guia-alena-video.mp4');

        abort_unless(is_file($path), 404, 'El video no está disponible por el momento.');

        $response = response()->file($path, ['Content-Type' => 'video/mp4']);
        // Sin caché larga: si se reemplaza el video, el navegador debe pedir el nuevo
        // (con ETag/Last-Modified revalida y recibe 304 si no cambió).
        $response->setPrivate();
        $response->setAutoEtag();
        $response->headers->addCacheControlDirective('no-cache');

        return $response;
    }
}
