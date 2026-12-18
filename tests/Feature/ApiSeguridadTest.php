<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Seguridad de la API de Género. Estos casos no tocan la base de datos: el middleware
 * responde antes de llegar al controlador.
 */
class ApiSeguridadTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['services.api.key' => 'clave-de-prueba']);
    }

    public function test_the_areas_of_a_dni_require_the_key(): void
    {
        $this->postJson('/api/personas/buscar-varios', ['dnis' => ['45032239']])->assertUnauthorized();

        $this->withHeaders(['API-KEY' => 'otra'])
            ->postJson('/api/personas/buscar-varios', ['dnis' => ['45032239']])
            ->assertUnauthorized();
    }

    public function test_it_fails_closed_when_the_key_is_not_configured(): void
    {
        config(['services.api.key' => null]);

        $this->withHeaders(['API-KEY' => 'clave-de-prueba'])
            ->postJson('/api/personas/buscar-varios', ['dnis' => ['45032239']])
            ->assertStatus(503);
    }

    public function test_the_entramados_proxy_requires_being_logged_in(): void
    {
        $this->get('/api/consultar-dni/45032239')->assertRedirect('/login');
    }
}
