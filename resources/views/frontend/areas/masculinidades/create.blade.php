@extends('frontend.layouts.front')

@section('title','Nuevo Caso - Masculinidades')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color: #5651A0;">
                <i class="bi bi-person-plus-fill"></i> Registro de Nuevo Caso
            </h2>
            <p class="text-muted">Módulo de Masculinidades - Registro de Agresores</p>
        </div>
        <a href="{{ route('masculinidades.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <form action="{{ route('masculinidades.store') }}" method="POST" enctype="multipart/form-data" data-validar>
        @csrf

        @include('frontend.areas.partials.form-validacion')

        {{-- 1. IDENTIFICACIÓN --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-person-badge me-2"></i>1. Identificación del Agresor y Responsables</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Agresor <span class="obligatorio">*</span></label>
                        <select name="persona_id" id="select-agresor" class="form-select @error('persona_id') is-invalid @enderror" required>
                            <option value="">Seleccione al hombre...</option>
                            @foreach($agresores as $agresor)
                                <option value="{{ $agresor->id }}" @selected(old('persona_id') == $agresor->id) data-domicilio="{{ $agresor->domicilio }}" data-barrio="{{ $agresor->barrio?->nombre }}">{{ $agresor->apellido }}, {{ $agresor->nombre }} (DNI: {{ $agresor->dni }})</option>
                            @endforeach
                        </select>
                        @error('persona_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Profesional a Cargo</label>
                        <select name="encargado_id" class="form-select border-primary-subtle select2-init @error('encargado_id') is-invalid @enderror">
                            <option value="">Seleccione encargado...</option>
                            @foreach($encargados as $encargado)
                                <option value="{{ $encargado->id }}" @selected(old('encargado_id') == $encargado->id)>
                                    {{ $encargado->apellido }}, {{ $encargado->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('encargado_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        @include('frontend.areas.partials.domicilio-persona', ['select' => '#select-agresor', 'conBarrio' => true])
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. CONTEXTO --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-journal-text me-2"></i>2. Contexto del Caso</h5>
            </div>
            <div class="card-body bg-light-subtle">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Derivación <span class="obligatorio">*</span></label>
                        <select name="derivacion_id" class="form-select @error('derivacion_id') is-invalid @enderror" required>
                            <option value="">Seleccione...</option>
                            @foreach($derivaciones as $d)
                                <option value="{{ $d->id }}" @selected(old('derivacion_id') == $d->id)>{{ $d->nombre }}</option>
                            @endforeach
                        </select>
                        @error('derivacion_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Situación Habitacional</label>
                        <select name="situacion_habitacional_id" class="form-select @error('situacion_habitacional_id') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach($situacionesHabitacionales as $sh)
                                <option value="{{ $sh->id }}" @selected(old('situacion_habitacional_id') == $sh->id)>{{ $sh->nombre }}</option>
                            @endforeach
                        </select>
                        @error('situacion_habitacional_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Espacio Grupal</label>
                        <select name="espacio_grupal_id" class="form-select @error('espacio_grupal_id') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach($espacioGrupal as $esp)
                                <option value="{{ $esp->id }}" @selected(old('espacio_grupal_id') == $esp->id)>{{ $esp->nombre}}</option>
                            @endforeach
                        </select>
                        @error('espacio_grupal_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-12 my-3">
                        <div class="p-3 border rounded bg-white">
                            <label class="form-label fw-bold text-danger"><i class="bi bi-exclamation-triangle"></i> Tipos de Violencia Ejercida</label>
                            <div class="row">
                                @foreach($tipoViolencia as $tipo)
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="tipo_violencia_id[]" value="{{ $tipo->id }}" @checked(in_array($tipo->id, old('tipo_violencia_id', []))) id="v{{ $tipo->id }}">
                                            <label class="form-check-label" for="v{{ $tipo->id }}">{{ $tipo->nombre }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    

                    <div class="col-md-4">
                        <label class="form-label fw-bold text-secondary">Reincidencia (Cant. veces)</label>
                        <input type="number" name="reincidencia" class="form-control @error('reincidencia') is-invalid @enderror" value="{{ old('reincidencia', 0) }}" min="0">
                        @error('reincidencia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nivel de Estudio</label>
                        <select name="nivel_estudio_id" class="form-select @error('nivel_estudio_id') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach($niveles as $nivel)
                                <option value="{{ $nivel->id }}" @selected(old('nivel_estudio_id') == $nivel->id)>{{ $nivel->nombre }}</option>
                            @endforeach
                        </select>
                        @error('nivel_estudio_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Estado Civil</label>
                        <select name="estado_civil_id" class="form-select @error('estado_civil_id') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach($estadosCiviles as $estado)
                                <option value="{{ $estado->id }}" @selected(old('estado_civil_id') == $estado->id)>{{ $estado->nombre }}</option>
                            @endforeach
                        </select>
                        @error('estado_civil_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Medidas Cautelares</label>

                        <select name="medida_id[]" class="form-select @error('medida_id') is-invalid @enderror" multiple>
                            @foreach($medidasCautelares as $medida)
                                <option value="{{ $medida->id }}" @selected(in_array($medida->id, old('medida_id', [])))>
                                    {{ $medida->nombre }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted d-block">Puede seleccionar varias</small>
                        @error('medida_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                                        {{-- COMPORTAMIENTOS Y CONDICIONES --}}
                    <div class="col-md-12 mt-3">
                        <label class="form-label fw-bold text-secondary text-uppercase small">Comportamientos y Condiciones</label>
                        <div class="row g-2 p-3 rounded border bg-white shadow-sm">
                            
                            <div class="col-md-4 border-end">
                                <div class="text-center">
                                    <div class="form-check form-switch d-inline-block">
                                        <input class="form-check-input" type="checkbox" name="trabaja" value="1" id="trabajaSwitch" @checked(old('trabaja'))>
                                        <label class="form-check-label fw-bold">¿Trabaja?</label>
                                    </div>
                                </div>
                                <div id="detalleTrabajoContainer" class="mt-2 px-2" style="{{ old('trabaja') ? '' : 'display: none;' }}">
                                    <input type="text" name="detalle_trabajo" value="{{ old('detalle_trabajo') }}" class="form-control form-control-sm @error('detalle_trabajo') is-invalid @enderror" placeholder="¿Dónde o de qué trabaja?">
                                </div>
                            </div>

                            <div class="col-md-4 border-end text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input" type="checkbox" name="consumo" value="1" @checked(old('consumo'))>
                                    <label class="form-check-label fw-bold text-warning">¿Consumo?</label>
                                </div>
                            </div>

                            <div class="col-md-4 text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input" type="checkbox" name="terapia" value="1" @checked(old('terapia'))>
                                    <label class="form-check-label fw-bold text-success">¿En Terapia?</label>
                                </div>
                            </div>

                            <div class="col-12 border-top mt-2 pt-2 text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input" type="checkbox" name="desobediencia" value="1" @checked(old('desobediencia'))>
                                    <label class="form-check-label fw-bold text-danger">¿Desobediencia?</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. GRUPO CONVIVIENTE --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-people me-2"></i>3. Grupo Conviviente</h5>
                <button type="button" class="btn btn-sm btn-primary" onclick="agregarFamiliar()">
                    <i class="bi bi-plus-circle"></i> Añadir Integrante
                </button>
            </div>
            <div class="card-body">
                <div id="grupoFamiliarContainer">
                    <p id="msgVacio" class="text-muted small text-center fst-italic py-2">No hay integrantes registrados en este formulario.</p>
                </div>
            </div>
        </div>

        {{-- OBSERVACIONES Y CIERRE --}}
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Situación Judicial (Resumen)</label>
                        <textarea name="situacion_judicial" class="form-control" rows="3" placeholder="Detalles de la causa...">{{ old('situacion_judicial') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Observaciones Adicionales</label>
                        <textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones') }}</textarea>
                    </div>
                    
                </div>
            </div>
            <div class="card-footer bg-light text-end py-3">
                <button type="submit" class="btn btn-lg text-white px-5 shadow-sm" style="background: #5651A0;">
                    <i class="bi bi-save-fill me-2"></i> FINALIZAR Y GUARDAR CASO
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    .card { border-radius: 12px; }
    .form-control:focus, .form-select:focus { border-color: #5651A0; box-shadow: 0 0 0 0.2rem rgba(86, 81, 160, 0.25); }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Lógica Trabaja
    const trabajaSwitch = document.getElementById('trabajaSwitch');
    const detalleTrabajoContainer = document.getElementById('detalleTrabajoContainer');

    function toggleTrabajo() {
        if (trabajaSwitch.checked) {
            detalleTrabajoContainer.style.display = 'block';
        } else {
            detalleTrabajoContainer.style.display = 'none';
            detalleTrabajoContainer.querySelector('input').value = ''; 
        }
    }
    trabajaSwitch.addEventListener('change', toggleTrabajo);

    // Lógica Dispositivo (solo si los campos existen en la vista)
    const debeDispositivo = document.getElementById('debeDispositivo');
    const camposDispositivo = document.getElementById('camposDispositivo');

    if (debeDispositivo && camposDispositivo) {
        const toggleDispositivo = () => {
            camposDispositivo.style.display = (debeDispositivo.value == "1") ? 'block' : 'none';
        };
        debeDispositivo.addEventListener('change', toggleDispositivo);
    }

    // Select2
    $('#select-agresor').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Escriba DNI, Nombre o Apellido...'
    });

    // Restaurar integrantes cargados si el servidor devolvió errores
    {{ \Illuminate\Support\Js::from(array_values(old('grupo', []))) }}.forEach(familiar => agregarFamiliar(familiar));
});

// Escapa texto antes de insertarlo en HTML generado con JS
function esc(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

// Lógica Grupo Familiar
let index = 0;
function agregarFamiliar(datos = {}) {
    const container = document.getElementById('grupoFamiliarContainer');
    document.getElementById('msgVacio')?.remove(); // Limpiar mensaje de vacío
    const vinculo = (datos.vinculo || '').toLowerCase();
    const opcion = (valor, texto) => `<option value="${valor}" ${vinculo === valor ? 'selected' : ''}>${texto}</option>`;

    const html = `
        <div class="card p-3 mt-3 border shadow-sm">
            <div class="row g-2">
                <div class="col-md-2"><input type="text" name="grupo[${index}][nombre]" value="${esc(datos.nombre)}" class="form-control" placeholder="Nombre"></div>
                <div class="col-md-2"><input type="text" name="grupo[${index}][apellido]" value="${esc(datos.apellido)}" class="form-control" placeholder="Apellido"></div>
                <div class="col-md-2"><input type="text" name="grupo[${index}][dni]" value="${esc(datos.dni)}" class="form-control" placeholder="DNI"></div>
                <div class="col-md-3"><input type="text" name="grupo[${index}][telefono]" value="${esc(datos.telefono)}" class="form-control" placeholder="Teléfono"></div>
                <div class="col-md-2">
                    <select name="grupo[${index}][vinculo]" class="form-select">
                        <option value="">Vínculo</option>
                        ${opcion('padre', 'Padre')}
                        ${opcion('madre', 'Madre')}
                        ${opcion('hijo/a', 'Hijo/a')}
                        ${opcion('hermano/a', 'Hermano/a')}
                        ${opcion('otro', 'Otro')}
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.card').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    index++;
}
$('select[name="medida_id[]"]').select2({
    theme: 'bootstrap-5',
    placeholder: "Seleccione medidas",
});

$('.select2-init').select2({
    theme: 'bootstrap-5',
    width: '100%',
    placeholder: 'Seleccione encargado...'
});
</script>
@endsection