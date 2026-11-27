<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Persona;
use App\Models\EstadoCivil;
use App\Models\NivelEstudio;
use App\Models\Provincia;
use App\Models\Localidad;
use App\Models\Barrio;
use App\Models\medidaCautelar;
use App\Models\SituacionHabitacional;
use Illuminate\Database\Eloquent\SoftDeletes;

class DireccionGeneroCaso extends Model
{
    use SoftDeletes;

    public const ESTADO_ABIERTO = 'abierto';
    public const ESTADO_CERRADO = 'cerrado';

    protected $table = 'direccion_genero_casos';

    protected $fillable = [
        'persona_id',
        'estado_civil_id',
        'genero',
        'provincia_id',
        'localidad_id',
        'barrio_id',
        'nivel_estudio_id',
        'trabaja',
        'organizacion_social',
        'organizacion_social_detalle',
        'debe_asistir_masculinidades',
        'medida_cautelar_id',
        'observaciones',
        'encargado_id',
        'agresor_id',
        'agresor_trabajo',
        'servicios_luz',
        'servicios_cable',
        'servicios_gas_natural',
        'denuncio_antes',
        'denuncio_antes_detalle',
        'nivel_gravedad',
        'amenaza_con_arma',
        'fecha_ultima_denuncia',
        'amenaza_tipo_arma',
        'tipo_violencia_id',
        'boton_panico_numero',
        'servicios_agua_potable',
        'servicios_internet',
        'situacion_habitacional_id',
        'deleted_by',          
        'motivo_eliminacion',
        'estado',
        'fecha_cierre',
        'motivo_cierre',
        'cerrado_por',
        'fecha_reapertura',
        'motivo_reapertura',
        'reabierto_por',
    ];

    protected $attributes = [
        'estado' => self::ESTADO_ABIERTO,
    ];

    protected $casts = [
        'debe_asistir_masculinidades' => 'boolean',
        'fecha_cierre' => 'datetime',
        'fecha_reapertura' => 'datetime',
    ];

    public function estaCerrado(): bool
    {
        return $this->estado === self::ESTADO_CERRADO;
    }

    public function scopeAbiertos($query)
    {
        return $query->where('estado', self::ESTADO_ABIERTO);
    }

    public function scopeCerrados($query)
    {
        return $query->where('estado', self::ESTADO_CERRADO);
    }

    public function cerradoPor()
    {
        return $this->belongsTo(\App\Models\User::class, 'cerrado_por');
    }

    public function reabiertoPor()
    {
        return $this->belongsTo(\App\Models\User::class, 'reabierto_por');
    }

    public function tipoViolencia()
    {
        return $this->belongsTo(TipoViolencia::class, 'tipo_violencia_id');
    }

    public function medidaCautelar()
    {
        return $this->belongsTo(medidaCautelar::class);
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }


    public function estadoCivil()
    {
        return $this->belongsTo(EstadoCivil::class,'estado_civil_id');
    }


    public function nivelEstudio()
    {
        return $this->belongsTo(NivelEstudio::class,'nivel_estudio_id');
    }


    public function provincia()
    {
        return $this->belongsTo(Provincia::class);
    }


    public function localidad()
    {
        return $this->belongsTo(Localidad::class);
    }


    public function barrio()
    {
        return $this->belongsTo(Barrio::class);
    }

    public function encargado()
    {
        return $this->belongsTo(Encargado::class,'encargado_id');
    }
    
    public function situacionHabitacional()
    {
        return $this->belongsTo(SituacionHabitacional::class, 'situacion_habitacional_id');
    }

    public function agresores()
    {
        return $this->belongsToMany(
            \App\Models\MasculinidadesCaso::class,
            'vinculos_casos',
            'genero_caso_id',
            'masculinidad_caso_id'
        )->withPivot([
            'hijos_en_comun',
            'relacion_actual',
            'descripcion_relacion',
            'tipo_vinculo',
            'observaciones',
            'fecha_vinculacion'
        ]);
    }

    public function intervenciones()
    {
        return $this->hasMany(DireccionGeneroIntervencion::class, 'caso_id')->orderBy('fecha_intervencion', 'desc');
    }

    public function grupoConviviente()
    {
        return $this->hasMany(DireccionGeneroGrupoConviviente::class, 'caso_id');
    }

    public function eliminador()
    {
        return $this->belongsTo(\App\Models\User::class, 'deleted_by');
    }

}