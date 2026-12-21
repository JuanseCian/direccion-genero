<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AreaMiddleware
{
    /**
     * Acepta una o varias áreas: `area:direccion_genero,masculinidades` deja pasar a quien
     * tenga cualquiera de ellas.
     */
    public function handle($request, Closure $next, ...$areas)
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    // Admin siempre puede
    if ($user->rol_id == 2) {
        return $next($request);
    }

    // Si tiene acceso al área
    if ($user->areas()->whereIn('nombre', $areas)->exists()) {
        return $next($request);
    }

    // Caso especial para IVE: permitir si tiene casos asignados
    if (in_array('ive', $areas, true) && $user->iveCasos()->exists()) {
        return $next($request);
    }

    abort(403,'No tiene permisos para esta área');
}
}
