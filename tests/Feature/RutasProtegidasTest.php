<?php

namespace Tests\Feature;

use App\Http\Middleware\AreaMiddleware;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route as Rutas;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\EsquemaMinimo;
use Tests\TestCase;

/**
 * Todas las pantallas, descargas y exportaciones de Género exigen sesión iniciada; las de
 * cada área, además, el permiso de esa área.
 */
class RutasProtegidasTest extends TestCase
{
    use EsquemaMinimo;

    /**
     * Rutas que quedan abiertas a propósito: la raíz (redirige al login), el manual y la
     * API, que se protege con la clave o con límite de consultas.
     */
    private const ABIERTAS = ['/', 'manuales', 'api/*', 'sanctum/*', '_ignition/*'];

    public function test_every_web_route_requires_login_or_is_for_guests(): void
    {
        $sinProteger = collect(Rutas::getRoutes()->getRoutes())
            ->reject(fn (Route $ruta) => Str::is(self::ABIERTAS, $ruta->uri()))
            ->reject(function (Route $ruta) {
                $middleware = $ruta->gatherMiddleware();

                return in_array('auth', $middleware, true) || in_array('guest', $middleware, true);
            })
            ->map(fn (Route $ruta) => implode('|', $ruta->methods()).' '.$ruta->uri())
            ->values()
            ->all();

        $this->assertSame([], $sinProteger, 'Rutas sin sesión iniciada: '.implode(', ', $sinProteger));
    }

    public function test_a_guest_is_sent_to_login_from_sensitive_routes(): void
    {
        foreach (['/adjuntos/1/descargar', '/personas', '/stats/ive/export', '/ive/caso/1/descargar', '/genero/intervenciones/1/edit'] as $ruta) {
            $this->get($ruta)->assertRedirect('/login');
        }
    }

    public function test_a_user_without_the_ive_area_cannot_download_ive_files_or_stats(): void
    {
        $this->exigirSqliteEnMemoria();
        $this->crearEsquemaMinimo();
        Storage::fake('local');
        Storage::disk('local')->put('adjuntos/ive.pdf', 'contenido');

        $usuarioGenero = $this->usuarioConArea('direccion_genero');
        $adjuntoIve = $this->adjunto('ive', 10);

        $this->actingAs($usuarioGenero)->get("/adjuntos/{$adjuntoIve}/descargar")->assertForbidden();
        $this->actingAs($usuarioGenero)->get('/stats/ive/export')->assertForbidden();
        $this->assertDatabaseCount('adjuntos_descargas', 0);
    }

    public function test_attachments_are_downloaded_by_users_of_their_area_or_assigned_to_the_ive_case(): void
    {
        $this->exigirSqliteEnMemoria();
        $this->crearEsquemaMinimo();
        Storage::fake('local');
        Storage::disk('local')->put('adjuntos/ive.pdf', 'contenido');

        $adjuntoGenero = $this->adjunto('intervencion_genero', 5);
        $adjuntoIve = $this->adjunto('ive', 10);

        $this->actingAs($this->usuarioConArea('direccion_genero'))
            ->get("/adjuntos/{$adjuntoGenero}/descargar")
            ->assertOk();

        $asignada = $this->usuarioConArea(null);
        DB::table('ive_casos')->insert(['id' => 10, 'persona_id' => 1]);
        DB::table('ive_caso_user')->insert(['user_id' => $asignada->id, 'ive_caso_id' => 10]);

        $this->actingAs($asignada)->get("/adjuntos/{$adjuntoIve}/descargar")->assertOk();
        $this->actingAs($asignada)->get("/adjuntos/{$adjuntoGenero}/descargar")->assertForbidden();
        $this->assertDatabaseHas('adjuntos_descargas', ['adjunto_id' => $adjuntoIve, 'usuario_id' => $asignada->id]);
    }

    public function test_masculinidades_routes_accept_either_area(): void
    {
        $this->exigirSqliteEnMemoria();
        $this->crearEsquemaMinimo();

        $pasa = function (User $usuario, string ...$areas): bool {
            Auth::login($usuario);

            try {
                return (new AreaMiddleware)->handle(Request::create('/'), fn () => response('ok'), ...$areas)->getContent() === 'ok';
            } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
                return false;
            }
        };

        $soloMasculinidades = $this->usuarioConArea('masculinidades');

        $this->assertTrue($pasa($soloMasculinidades, 'direccion_genero', 'masculinidades'));
        $this->assertFalse($pasa($soloMasculinidades, 'direccion_genero'));
        $this->assertFalse($pasa($soloMasculinidades, 'ive'));
        $this->assertTrue($pasa($this->usuarioConArea('direccion_genero'), 'direccion_genero', 'masculinidades'));

        $masculinidades = collect(\Illuminate\Support\Facades\Route::getRoutes()->getRoutes())
            ->filter(fn (Route $ruta) => str_starts_with($ruta->uri(), 'masculinidades') || $ruta->uri() === 'stats/masculinidades/export');

        $this->assertNotEmpty($masculinidades);
        $masculinidades->each(fn (Route $ruta) => $this->assertContains('area:direccion_genero,masculinidades', $ruta->gatherMiddleware(), $ruta->uri()));
    }

    private function usuarioConArea(?string $area): User
    {
        $usuario = new User;
        $usuario->forceFill([
            'username' => Str::random(8),
            'password' => bcrypt('secreta'),
            'nombre' => 'Usuaria',
            'apellido' => 'Prueba',
            'rol_id' => 1,
        ])->save();

        if ($area !== null) {
            $areaId = DB::table('areas')->where('nombre', $area)->value('id')
                ?? DB::table('areas')->insertGetId(['nombre' => $area]);
            DB::table('area_user')->insert(['user_id' => $usuario->id, 'area_id' => $areaId]);
        }

        return $usuario;
    }

    private function adjunto(string $entidadTipo, int $entidadId): int
    {
        return DB::table('adjuntos')->insertGetId([
            'entidad_tipo' => $entidadTipo,
            'entidad_id' => $entidadId,
            'nombre_original' => 'archivo.pdf',
            'nombre_guardado' => 'archivo.pdf',
            'ruta' => 'adjuntos/ive.pdf',
            'subido_por' => 1,
        ]);
    }
}
