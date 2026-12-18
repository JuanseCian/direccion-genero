<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Exige el encabezado API-KEY con la clave configurada en API_KEY.
 *
 * Si la clave no está configurada en el servidor, rechaza todo (falla cerrado):
 * nunca expone datos por un .env incompleto.
 */
class VerificarApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $clave = (string) config('services.api.key');
        $enviada = (string) $request->header('API-KEY', '');

        if ($clave === '') {
            return response()->json(['message' => 'La API no está configurada.'], 503);
        }

        if ($enviada === '' || ! hash_equals($clave, $enviada)) {
            return response()->json(['message' => 'No autorizado.'], 401);
        }

        return $next($request);
    }
}
