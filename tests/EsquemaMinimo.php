<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * El esquema de Género vive en el volcado SQL y no en migraciones, así que los tests que
 * necesitan base arman solo las tablas que usan, sobre SQLite en memoria.
 *
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test
 */
trait EsquemaMinimo
{
    protected function exigirSqliteEnMemoria(): void
    {
        if (getenv('DB_CONNECTION') !== 'sqlite' || getenv('DB_DATABASE') !== ':memory:') {
            $this->markTestSkipped('Correr con DB_CONNECTION=sqlite DB_DATABASE=:memory: para no tocar la base local.');
        }
    }

    protected function crearEsquemaMinimo(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('password');
            $table->string('nombre');
            $table->string('apellido');
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->unsignedBigInteger('rol_id')->default(3);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        Schema::create('area_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('area_id');
        });

        Schema::create('ive_caso_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ive_caso_id');
        });

        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->nullable();
            $table->string('apellido')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('dni')->nullable();
            $table->timestamps();
        });

        Schema::create('direccion_genero_casos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('persona_id');
            $table->unsignedBigInteger('agresor_id')->nullable();
            $table->string('estado')->default('abierto');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('masculinidades_casos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('persona_id');
            $table->date('fecha_finalizacion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ive_casos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('persona_id');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ive_intervenciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ive_caso_id');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('adjuntos', function (Blueprint $table) {
            $table->id();
            $table->string('entidad_tipo');
            $table->unsignedBigInteger('entidad_id');
            $table->string('nombre_original');
            $table->string('nombre_guardado');
            $table->string('ruta');
            $table->unsignedBigInteger('subido_por');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('adjuntos_descargas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('adjunto_id');
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->timestamp('fecha_descarga')->nullable();
            $table->string('ip')->nullable();
        });
    }
}
