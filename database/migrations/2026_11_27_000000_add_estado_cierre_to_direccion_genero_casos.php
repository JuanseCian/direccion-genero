<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private string $tableName = 'direccion_genero_casos';

    private array $columns = [
        'estado',
        'fecha_cierre',
        'motivo_cierre',
        'cerrado_por',
        'fecha_reapertura',
        'motivo_reapertura',
        'reabierto_por',
    ];

    public function up(): void
    {
        Schema::table($this->tableName, function (Blueprint $table) {
            if (!Schema::hasColumn($this->tableName, 'estado')) {
                $table->string('estado', 20)->default('abierto')->index();
            }
            if (!Schema::hasColumn($this->tableName, 'fecha_cierre')) {
                $table->timestamp('fecha_cierre')->nullable();
            }
            if (!Schema::hasColumn($this->tableName, 'motivo_cierre')) {
                $table->text('motivo_cierre')->nullable();
            }
            if (!Schema::hasColumn($this->tableName, 'cerrado_por')) {
                $table->unsignedBigInteger('cerrado_por')->nullable();
            }
            if (!Schema::hasColumn($this->tableName, 'fecha_reapertura')) {
                $table->timestamp('fecha_reapertura')->nullable();
            }
            if (!Schema::hasColumn($this->tableName, 'motivo_reapertura')) {
                $table->text('motivo_reapertura')->nullable();
            }
            if (!Schema::hasColumn($this->tableName, 'reabierto_por')) {
                $table->unsignedBigInteger('reabierto_por')->nullable();
            }
        });
    }

    public function down(): void
    {
        $existentes = array_values(array_filter(
            $this->columns,
            fn ($col) => Schema::hasColumn($this->tableName, $col)
        ));

        if ($existentes) {
            Schema::table($this->tableName, function (Blueprint $table) use ($existentes) {
                if (in_array('estado', $existentes)) {
                    $table->dropIndex(['estado']);
                }
                $table->dropColumn($existentes);
            });
        }
    }
};
