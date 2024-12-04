<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,...$permisos): Response
    {
        if (! $request->user() || ! $request->user()->hasAnyPermission($permisos)) {
            abort(403, 'No tienes los permisos necesarios para acceder a este recurso.');
        }
        return $next($request);
    }
}
