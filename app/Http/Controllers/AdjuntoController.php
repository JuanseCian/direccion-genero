<?php

namespace App\Http\Controllers;

use App\Models\Adjunto;
use App\Models\IveIntervencion;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdjuntoController extends Controller
{
    public function descargar($id, Request $request)
    {
        $adjunto = Adjunto::findOrFail($id);

        abort_unless($this->puedeDescargar($request->user(), $adjunto), 403, 'No tiene permisos para este adjunto');

        if (!Storage::disk('local')->exists($adjunto->ruta)) {
            abort(404, 'Archivo no encontrado');
        }

        // Registrar la descarga
        DB::table('adjuntos_descargas')->insert([
            'adjunto_id' => $adjunto->id,
            'usuario_id' => auth()->id(),
            'fecha_descarga' => now(),
            'ip' => $request->ip()
        ]);

        return Storage::disk('local')->download(
            $adjunto->ruta,
            $adjunto->nombre_original
        );
    }

    /**
     * Cada adjunto pertenece a un área según su entidad. Los adjuntos de IVE también los
     * descarga quien tiene asignado el caso, igual que en AreaMiddleware.
     */
    private function puedeDescargar(User $user, Adjunto $adjunto): bool
    {
        if ($user->esAdmin()) {
            return true;
        }

        return match ($adjunto->entidad_tipo) {
            'genero', 'intervencion_genero' => $user->tieneArea('direccion_genero'),
            'masculinidades', 'intervencion_masculinidades' => $user->tieneArea('direccion_genero') || $user->tieneArea('masculinidades'),
            'ive' => $user->tieneArea('ive') || $user->iveCasos()->whereKey($adjunto->entidad_id)->exists(),
            'intervencion_ive' => $user->tieneArea('ive')
                || $user->iveCasos()->whereKey(IveIntervencion::whereKey($adjunto->entidad_id)->value('ive_caso_id'))->exists(),
            default => false,
        };
    }
}
