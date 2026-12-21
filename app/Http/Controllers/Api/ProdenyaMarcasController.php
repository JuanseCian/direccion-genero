<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DireccionGeneroCaso;
use App\Models\Persona;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Marcas de la Dirección de Género para Prodenya, que las muestra en el legajo del niño
 * y de su red familiar. Solo devuelve si la persona tiene casos y cuántos están abiertos:
 * nunca observaciones, intervenciones ni datos personales.
 *
 * La marca de IVE siendo menor de edad solo se envía si PRODENYA_COMPARTIR_IVE está activo
 * (Ley 27.610: requiere el visto bueno legal antes de encenderlo).
 */
class ProdenyaMarcasController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validados = $request->validate([
            'dnis' => ['required', 'array', 'max:30'],
            'dnis.*' => ['required', 'string', 'regex:/^\d{7,8}$/'],
        ]);

        $compartirIve = (bool) config('services.prodenya.compartir_ive');

        $personas = Persona::query()
            ->whereIn('dni', array_unique($validados['dnis']))
            ->withCount([
                'casosGenero as victima_casos',
                'casosGenero as victima_abiertos' => fn ($query) => $query->where('estado', DireccionGeneroCaso::ESTADO_ABIERTO),
                'casosAgresor as agresor_genero',
                'casosMasculinidades as masculinidades_casos',
                'casosMasculinidades as masculinidades_abiertos' => fn ($query) => $query->whereNull('fecha_finalizacion'),
            ])
            ->when($compartirIve, fn ($query) => $query->with('casosIve:id,persona_id,created_at'))
            ->get();

        return response()->json([
            'personas' => $personas->map(fn (Persona $persona) => array_filter([
                'dni' => $persona->dni,
                'url' => route('personas.edit', $persona->id),
                'victima' => [
                    'casos' => $persona->victima_casos,
                    'abiertos' => $persona->victima_abiertos,
                ],
                'agresor' => [
                    'genero' => $persona->agresor_genero > 0,
                    'masculinidades' => [
                        'casos' => $persona->masculinidades_casos,
                        'abiertos' => $persona->masculinidades_abiertos,
                    ],
                ],
                'ive_menor' => $compartirIve ? $this->tuvoIveSiendoMenor($persona) : null,
            ], fn ($valor) => $valor !== null))->values(),
        ]);
    }

    private function tuvoIveSiendoMenor(Persona $persona): bool
    {
        if (! $persona->fecha_nacimiento) {
            return false;
        }

        $mayoriaDeEdad = Carbon::parse($persona->fecha_nacimiento)->addYears(18);

        return $persona->casosIve->contains(fn ($caso) => $caso->created_at && Carbon::parse($caso->created_at)->lt($mayoriaDeEdad));
    }
}
