<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\EsquemaMinimo;
use Tests\TestCase;

/**
 * Endpoint /api/prodenya/marcas: solo marcas de víctima, agresor y (si está habilitado) IVE.
 */
class ApiProdenyaMarcasTest extends TestCase
{
    use EsquemaMinimo;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.api.key' => 'clave-de-prueba', 'services.prodenya.compartir_ive' => false]);
    }

    private function consultar(array $dnis, ?string $clave = 'clave-de-prueba')
    {
        return $this->withHeaders($clave === null ? [] : ['API-KEY' => $clave])
            ->postJson('/api/prodenya/marcas', ['dnis' => $dnis]);
    }

    private function persona(string $dni, string $fechaNacimiento = '1990-01-01'): int
    {
        return DB::table('personas')->insertGetId([
            'nombre' => 'Ana',
            'apellido' => 'Prueba',
            'dni' => $dni,
            'fecha_nacimiento' => $fechaNacimiento,
        ]);
    }

    public function test_it_requires_the_api_key(): void
    {
        $this->consultar(['30111222'], null)->assertUnauthorized();
        $this->consultar(['30111222'], 'otra')->assertUnauthorized();
    }

    public function test_it_validates_the_dnis(): void
    {
        $this->consultar(array_map(fn ($numero) => (string) (30000000 + $numero), range(1, 31)))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('dnis');

        $this->consultar(['12ab'])->assertJsonValidationErrors('dnis.0');
    }

    public function test_it_returns_only_victim_and_aggressor_marks(): void
    {
        $this->exigirSqliteEnMemoria();
        $this->crearEsquemaMinimo();

        $victima = $this->persona('30111222');
        $agresor = $this->persona('20333444');
        $this->persona('40555666');

        DB::table('direccion_genero_casos')->insert([
            ['persona_id' => $victima, 'agresor_id' => $agresor, 'estado' => 'abierto', 'deleted_at' => null],
            ['persona_id' => $victima, 'agresor_id' => null, 'estado' => 'cerrado', 'deleted_at' => null],
            ['persona_id' => $victima, 'agresor_id' => null, 'estado' => 'abierto', 'deleted_at' => now()],
        ]);
        DB::table('masculinidades_casos')->insert([
            ['persona_id' => $agresor, 'fecha_finalizacion' => null],
            ['persona_id' => $agresor, 'fecha_finalizacion' => '2026-01-01'],
        ]);
        DB::table('ive_casos')->insert(['persona_id' => $victima, 'created_at' => now()]);

        $respuesta = $this->consultar(['30111222', '20333444', '40555666', '99999999'])->assertOk();

        $porDni = collect($respuesta->json('personas'))->keyBy('dni');

        $this->assertCount(3, $porDni);
        $this->assertSame(['casos' => 2, 'abiertos' => 1], $porDni['30111222']['victima']);
        $this->assertFalse($porDni['30111222']['agresor']['genero']);
        $this->assertTrue($porDni['20333444']['agresor']['genero']);
        $this->assertSame(['casos' => 2, 'abiertos' => 1], $porDni['20333444']['agresor']['masculinidades']);
        $this->assertSame(['casos' => 0, 'abiertos' => 0], $porDni['40555666']['victima']);
        $this->assertStringEndsWith("/personas/{$victima}/edit", $porDni['30111222']['url']);
        $this->assertArrayNotHasKey('ive_menor', $porDni['30111222']);
        $this->assertSame(['dni', 'url', 'victima', 'agresor'], array_keys($porDni['30111222']));
    }

    public function test_the_ive_mark_is_sent_only_when_enabled_and_only_for_cases_as_a_minor(): void
    {
        $this->exigirSqliteEnMemoria();
        $this->crearEsquemaMinimo();
        config(['services.prodenya.compartir_ive' => true]);

        $menor = $this->persona('45111222', '2010-05-01');
        $adulta = $this->persona('25333444', '1990-05-01');
        DB::table('ive_casos')->insert([
            ['persona_id' => $menor, 'created_at' => '2026-03-01 10:00:00'],
            ['persona_id' => $adulta, 'created_at' => '2026-03-01 10:00:00'],
        ]);

        $porDni = collect($this->consultar(['45111222', '25333444'])->assertOk()->json('personas'))->keyBy('dni');

        $this->assertTrue($porDni['45111222']['ive_menor']);
        $this->assertFalse($porDni['25333444']['ive_menor']);
    }

    public function test_the_autocomplete_stays_open_with_a_low_limit_and_the_key_gets_a_wide_one(): void
    {
        $this->exigirSqliteEnMemoria();
        $this->crearEsquemaMinimo();

        foreach (range(1, 30) as $intento) {
            $this->getJson('/api/persona/30111222')->assertOk();
        }

        $this->getJson('/api/persona/30111222')->assertStatus(429);

        foreach (range(1, 40) as $intento) {
            $this->withHeaders(['API-KEY' => 'clave-de-prueba'])->getJson('/api/persona/30111222')->assertOk();
        }
    }
}
