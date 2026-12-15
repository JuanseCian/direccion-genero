@extends('frontend.layouts.front')

@section('title', 'Nuevo Legajo de Género')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container-fluid py-4">
    {{-- ENCABEZADO --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color: #5651A0;">
                <i class="bi bi-file-earmark-plus-fill"></i> Nuevo Legajo: Área Género
            </h2>
            <p class="text-muted">Módulo de Género - Registro y Seguimiento</p>
        </div>
        <a href="{{ route('genero.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <form action="{{ route('genero.store') }}" method="POST" data-validar>
        @csrf

        @include('frontend.areas.partials.form-validacion')

        {{-- Alerta IVE --}}
        <div id="alerta-vinculacion" class="alert alert-warning border-0 shadow-sm mb-4 d-none animate__animated animate__fadeIn">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-exclamation me-3 fs-3"></i>
                <div>
                    <strong>Atención: Legajo en IVE Detectado</strong><br>
                    Esta persona ya posee un registro activo en la <strong>Dirección de IVE</strong>.
                </div>
            </div>
        </div>

        {{-- 1. IDENTIFICACIÓN Y UBICACIÓN --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-person-badge me-2"></i>1. Identificación y Ubicación</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label fw-bold text-secondary">Persona <span class="obligatorio">*</span></label>
                        <select name="persona_id" id="persona_id" class="form-select @error('persona_id') is-invalid @enderror" required>
                            <option value="">Seleccione una persona...</option>
                            @foreach($personas as $persona)
                                <option value="{{ $persona->id }}"
                                    data-provincia="{{ $persona->provincia_id }}"
                                    data-localidad="{{ $persona->localidad_id }}"
                                    data-barrio="{{ $persona->barrio_id }}"
                                    data-nivel="{{ $persona->nivel_estudio_id }}"
                                    data-trabaja="{{ $persona->trabaja }}"
                                    data-domicilio="{{ $persona->domicilio }}"
                                    data-vinculada="{{ in_array($persona->id, $idsIve) ? 'true' : 'false' }}"
                                    @selected(old('persona_id') == $persona->id)>
                                    {{ $persona->apellido }}, {{ $persona->nombre }} (DNI {{ $persona->dni }})
                                    {{ in_array($persona->id, $idsIve) ? ' ⚠️' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('persona_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('personas.create') }}" target="_blank" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg"></i> Nueva persona
                        </a>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="genero" class="form-label fw-bold text-secondary">Género autopercibido</label>
                        <input type="text" name="genero" id="genero" class="form-control @error('genero') is-invalid @enderror" value="{{ old('genero') }}" placeholder="Ej: Mujer Trans, No binario">
                    </div>
                    <div class="col-md-8"></div> {{-- Espaciador para mantener el grid ordenado --}}

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Provincia</label>
                        <select name="provincia_id" id="provincia_id" class="@error('provincia_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($provincias as $provincia)
                                <option value="{{ $provincia->id }}" @selected(old('provincia_id') == $provincia->id)>{{ $provincia->nombre }}</option>
                            @endforeach
                        </select>
                        @error('provincia_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Localidad</label>
                        <select name="localidad_id" id="localidad_id" class="@error('localidad_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($localidades as $localidad)
                                <option value="{{ $localidad->id }}" @selected(old('localidad_id') == $localidad->id)>{{ $localidad->nombre }}</option>
                            @endforeach
                        </select>
                        @error('localidad_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Barrio</label>
                        <select name="barrio_id" id="barrio_id" class="@error('barrio_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($barrios as $barrio)
                                <option value="{{ $barrio->id }}" @selected(old('barrio_id') == $barrio->id)>{{ $barrio->nombre }}</option>
                            @endforeach
                        </select>
                        @error('barrio_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-8 ms-auto">
                        @include('frontend.areas.partials.domicilio-persona', ['select' => '#persona_id'])
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. SITUACIÓN SOCIO-EDUCATIVA --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-info-circle me-2"></i>2. Situación Socio-Educativa</h5>
            </div>
            <div class="card-body bg-light-subtle">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Estado Civil</label>
                        <select name="estado_civil_id" id="estado_civil_id" class="@error('estado_civil_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($estados_civiles as $estado)
                                <option value="{{ $estado->id }}" @selected(old('estado_civil_id') == $estado->id)>{{ $estado->nombre }}</option>
                            @endforeach
                        </select>
                        @error('estado_civil_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nivel de Estudio</label>
                        <select name="nivel_estudio_id" id="nivel_estudio_id" class="@error('nivel_estudio_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($niveles_estudio as $nivel)
                                <option value="{{ $nivel->id }}" @selected(old('nivel_estudio_id') == $nivel->id)>{{ $nivel->nombre }}</option>
                            @endforeach
                        </select>
                        @error('nivel_estudio_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-secondary">¿Trabaja actualmente?</label>
                        <select name="trabaja" id="trabaja" class="form-select border-primary-subtle">
                            <option value="0" @selected(old('trabaja') == '0')>No</option>
                            <option value="1" @selected(old('trabaja') == '1')>Sí</option>
                        </select>
                    </div>

                    <div class="col-md-12 my-3">
                        <div class="p-3 border rounded bg-white shadow-sm">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-secondary">¿Participa en organización social?</label>
                                    <select name="organizacion_social" id="organizacion_social" class="form-select border-info">
                                        <option value="0" @selected(old('organizacion_social') == '0')>No</option>
                                        <option value="1" @selected(old('organizacion_social') == '1')>Sí</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold text-secondary">Detalle de la organización</label>
                                    <input type="text" name="organizacion_social_detalle" class="form-control" value="{{ old('organizacion_social_detalle') }}" placeholder="Nombre de la institución o agrupación">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. SITUACIÓN HABITACIONAL Y SERVICIOS --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-house-door me-2"></i>3. Situación Habitacional y Servicios</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Situación Habitacional</label>
                        <select name="situacion_habitacional_id" class="@error('situacion_habitacional_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($situacionesHabitacionales as $sh)
                                <option value="{{ $sh->id }}" @selected(old('situacion_habitacional_id') == $sh->id)>{{ $sh->nombre }}</option>
                            @endforeach
                        </select>
                        @error('situacion_habitacional_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold d-block">Servicios Básicos</label>
                        <div class="d-flex flex-wrap gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios_luz" value="1" @checked(old('servicios_luz')) id="srv_luz">
                                <label class="form-check-label" for="srv_luz">Luz</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios_cable" value="1" @checked(old('servicios_cable')) id="srv_cable">
                                <label class="form-check-label" for="srv_cable">Cable</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios_gas_natural" value="1" @checked(old('servicios_gas_natural')) id="srv_gas">
                                <label class="form-check-label" for="srv_gas">Gas Natural</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios_agua_potable" value="1" @checked(old('servicios_agua_potable')) id="srv_agua">
                                <label class="form-check-label" for="srv_agua">Agua potable</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios_internet" value="1" @checked(old('servicios_internet')) id="srv_int">
                                <label class="form-check-label" for="srv_int">Internet</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. GRUPO CONVIVIENTE --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-people me-2"></i>4. Grupo Conviviente</h5>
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

        {{-- 5. AGRESORES VINCULADOS --}}
        <div class="card shadow-sm border-0 mb-4 border-start border-4" style="border-color:#dc3545!important;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-danger">
                    <i class="bi bi-person-exclamation me-2"></i>5. Agresores Vinculados
                </h5>
                <button type="button" class="btn btn-sm btn-outline-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAgresores">
                    <i class="bi bi-plus-circle"></i> Vincular Agresor
                </button>
            </div>

            <div class="card-body">
                <div id="lista-agresores" class="row g-3">
                    {{-- A diferencia del edit, aquí inicia vacío y se llena con JS --}}
                </div>
            </div>
        </div>

        {{-- 6. ANTECEDENTES Y VIOLENCIA --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-warning text-darken"><i class="bi bi-shield-exclamation me-2"></i>6. Antecedentes y Violencia</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-center mb-3">
                    <div class="col-md-3">
                        <div class="form-check mt-3">
                            <input type="checkbox" class="form-check-input" name="denuncio_antes" value="1" @checked(old('denuncio_antes')) id="denuncio">
                            <label class="form-check-label fw-bold" for="denuncio">¿Denunció antes?</label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label fw-bold">Detalle de denuncias anteriores</label>
                        <input type="text" name="denuncio_antes_detalle" class="form-control" value="{{ old('denuncio_antes_detalle') }}" placeholder="Especificar juzgado, fechas o detalles relevantes">
                    </div>
                </div>

                <hr class="text-muted my-4">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Medida Cautelar</label>
                        <select name="medida_cautelar_id" class="@error('medida_cautelar_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($medida as $med)
                                <option value="{{ $med->id }}" @selected(old('medida_cautelar_id') == $med->id)>{{ $med->nombre }}</option>
                            @endforeach
                        </select>
                        @error('medida_cautelar_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tipo de violencia</label>
                        <select name="tipo_violencia_id" id="tipo_violencia_id" class="@error('tipo_violencia_id') is-invalid @enderror form-select">
                            <option value="">Seleccione...</option>
                            @foreach($tipos_violencia as $tipo)
                                <option value="{{ $tipo->id }}" @selected(old('tipo_violencia_id') == $tipo->id)>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_violencia_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nivel de Gravedad</label>

                        <select name="nivel_gravedad" class="form-select">

                        <option value="3" @selected(old('nivel_gravedad') == '3')>Alto</option>
                        <option value="2" @selected(old('nivel_gravedad') == '2')>Medio</option>
                        <option value="1" @selected(old('nivel_gravedad') == '1')>Bajo</option>

                        </select>
                        </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Fecha última denuncia</label>
                        <input type="date" name="fecha_ultima_denuncia" class="form-control @error('fecha_ultima_denuncia') is-invalid @enderror" value="{{ old('fecha_ultima_denuncia') }}">
                        @error('fecha_ultima_denuncia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" name="amenaza_con_arma" value="1" @checked(old('amenaza_con_arma')) id="arma">
                            <label class="form-check-label fw-bold text-danger" for="arma">¿Amenaza con arma?</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tipo de arma</label>
                        <input type="text" name="amenaza_tipo_arma" class="form-control" value="{{ old('amenaza_tipo_arma') }}" placeholder="Fuego, blanca...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Número botón de pánico</label>
                        <input type="text" name="boton_panico_numero" class="form-control" value="{{ old('boton_panico_numero') }}" placeholder="N° de dispositivo">
                    </div>
                </div>
            </div>
        </div>

        {{-- 7. RESPONSABLE Y OBSERVACIONES --}}
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="bi bi-person-check me-2"></i>7. Responsable y Cierre</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-secondary">Profesional a Cargo <span class="obligatorio">*</span></label>
                        <select name="encargado_id" class="@error('encargado_id') is-invalid @enderror form-select border-primary-subtle" required>
                            <option value="">Seleccione encargado...</option>
                            @foreach($encargados as $encargado)
                                <option value="{{ $encargado->id }}" @selected(old('encargado_id') == $encargado->id)>{{ $encargado->apellido }} {{ $encargado->nombre }}</option>
                            @endforeach
                        </select>
                        @error('encargado_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold text-secondary">Observaciones Adicionales</label>
                        <textarea name="observaciones" class="form-control" rows="2" placeholder="Notas importantes sobre el caso...">{{ old('observaciones') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light p-4">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-lg text-white px-5 shadow-sm" style="background: #5651A0;">
                        <i class="bi bi-save-fill me-2"></i> GUARDAR LEGAJO
                    </button>
                </div>
            </div>
        </div>
        
        {{-- MODAL BUSCAR AGRESORES --}}
        <div class="modal fade" id="modalAgresores" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header text-white" style="background:#dc3545;">
                        <h5 class="modal-title">
                            <i class="bi bi-search me-2"></i> Vincular Legajo Masculinidades
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body bg-light">
                        <div class="input-group mb-3 shadow-sm">
                            <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="busquedaAgresor" class="form-control border-0" placeholder="Buscar por nombre o DNI">
                        </div>

                        <div class="table-responsive bg-white rounded shadow-sm border" style="max-height:400px;">
                            <table class="table table-hover mb-0 text-sm">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Legajo</th>
                                        <th>Nombre</th>
                                        <th>DNI</th>
                                        <th class="text-end">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaResultadosAgresores">
                                    @foreach($casosMasculinidades as $casoM)
                                        <tr class="fila-agresor">
                                            <td class="fw-bold text-danger">#{{ $casoM->id }}</td>
                                            <td>{{ $casoM->persona->apellido }}, {{ $casoM->persona->nombre }}</td>
                                            <td>{{ $casoM->persona->dni }}</td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="agregarAgresor({{ $casoM->id }}, '{{ $casoM->persona->apellido }}, {{ $casoM->persona->nombre }}')">
                                                    <i class="bi bi-link-45deg"></i> Vincular
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL INFO VÍNCULO --}}
        <div class="modal fade" id="modalInfoVinculo">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header text-white" style="background:#17a2b8;">
                        <h5 class="modal-title">
                            <i class="bi bi-diagram-3 me-2"></i> Detalles del vínculo
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p class="fw-bold mb-3 text-secondary" id="infoVinculoNombre"></p>
                        <input type="hidden" id="infoVinculoId">

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Hijos en común</label>
                            <input type="number" id="infoHijos" class="form-control" value="0">
                        </div>

                        <div class="mb-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="infoRelacion">
                            <label class="form-check-label fw-bold small">¿Tienen relación actualmente?</label>
                        </div>

                        <div class="mb-3" id="infoDescContainer" style="display:none;">
                            <label class="form-label fw-bold small">Descripción relación</label>
                            <input type="text" id="infoDesc" class="form-control">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-info text-white btn-sm px-4" onclick="guardarInfoVinculo()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .card { border-radius: 12px; }
    .form-control:focus, .form-select:focus { 
        border-color: #5651A0; 
        box-shadow: 0 0 0 0.2rem rgba(86, 81, 160, 0.25); 
    }
    .text-darken { color: #d97706 !important; }
</style>

<script>
// Escapa texto antes de insertarlo en HTML generado con JS
function esc(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

$(document).ready(function() {
    // Inicializar Select2
    $('#persona_id, #agresor_select').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Escriba para buscar...'
    });

    function actualizarAlertaIve(selectedOption) {
        const alerta = document.getElementById('alerta-vinculacion');
        const vinculada = selectedOption && selectedOption.value && selectedOption.dataset.vinculada === 'true';
        alerta.classList.toggle('d-none', !vinculada);
    }

    // Si se volvió del servidor con datos cargados, solo mostramos la alerta (sin pisar los campos)
    actualizarAlertaIve($('#persona_id').find(':selected')[0]);

    // Lógica de autocompletado y alerta IVE
    $('#persona_id').on('change', function() {
        const selectedOption = $(this).find(':selected')[0];
        actualizarAlertaIve(selectedOption);

        if (selectedOption && selectedOption.value) {

            $('#provincia_id').val(selectedOption.dataset.provincia || '').trigger('change');
            $('#localidad_id').val(selectedOption.dataset.localidad || '').trigger('change');
            $('#barrio_id').val(selectedOption.dataset.barrio || '').trigger('change');
            $('#nivel_estudio_id').val(selectedOption.dataset.nivel || '').trigger('change');
            $('#trabaja').val(selectedOption.dataset.trabaja ?? 0);
        }
    });

    // Autocompletar datos del Agresor
    $('#agresor_select').on('change', function() {
        const selectedOption = $(this).find(':selected')[0];
        if(selectedOption && selectedOption.value) {
            $('#agresor_dni').val(selectedOption.dataset.dni || '');
            $('#agresor_tel').val(selectedOption.dataset.telefono || '');
            $('#agresor_dom').val(selectedOption.dataset.domicilio || '');
            $('#agresor_casos').val(selectedOption.dataset.casos || '0');
        } else {
            $('#agresor_dni, #agresor_tel, #agresor_dom, #agresor_casos').val('');
        }
    });
});

// Lógica Grupo Familiar
let index = 0;
function agregarFamiliar(datos = null) {
    const container = document.getElementById('grupoFamiliarContainer');
    const msgVacio = document.getElementById('msgVacio');
    if(msgVacio) msgVacio.remove();

    const nombre = esc(datos ? datos.nombre : '');
    const apellido = esc(datos ? datos.apellido : '');
    const dni = esc(datos ? (datos.dni || '') : '');
    const telefono = esc(datos ? (datos.telefono || '') : '');
    const vinculo = datos ? (datos.vinculo || '').toLowerCase() : '';

    const html = `
        <div class="card p-3 mt-3 border shadow-sm animate__animated animate__fadeInUp">
            <div class="row g-2 align-items-center">
                <div class="col-md-2">
                    <input type="text" name="grupo[${index}][nombre]" value="${nombre}" class="form-control" placeholder="Nombre *" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="grupo[${index}][apellido]" value="${apellido}" class="form-control" placeholder="Apellido *" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="grupo[${index}][dni]" value="${dni}" class="form-control" placeholder="DNI">
                </div>
                <div class="col-md-2">
                    <input type="text" name="grupo[${index}][telefono]" value="${telefono}" class="form-control" placeholder="Teléfono">
                </div>
                <div class="col-md-3">
                    <select name="grupo[${index}][vinculo]" class="form-select" required>
                        <option value="">Vínculo *</option>
                        <option value="padre" ${vinculo === 'padre' ? 'selected' : ''}>Padre</option>
                        <option value="madre" ${vinculo === 'madre' ? 'selected' : ''}>Madre</option>
                        <option value="hijo/a" ${vinculo === 'hijo/a' ? 'selected' : ''}>Hijo/a</option>
                        <option value="hermano/a" ${vinculo === 'hermano/a' ? 'selected' : ''}>Hermano/a</option>
                        <option value="pareja" ${vinculo === 'pareja' ? 'selected' : ''}>Pareja</option>
                        <option value="otro" ${vinculo === 'otro' ? 'selected' : ''}>Otro</option>
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="this.closest('.card').remove()">
                        <i class="bi bi-trash fs-5"></i>
                    </button>
                </div>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    index++;
}

// --- LÓGICA DE AGRESORES ---
const urlBaseMasculinidades = "{{ route('masculinidades.edit', ':id') }}";

function agregarAgresor(id, nombre) {
    if(document.getElementById('agresor-item-' + id)) {
        alert('Este agresor ya está vinculado');
        return;
    }

    renderAgresor(id, nombre);
    bootstrap.Modal.getInstance(document.getElementById('modalAgresores')).hide();

    // Abrimos automáticamente el modal para configurar los hijos/relación
    setTimeout(() => abrirInfoVinculo(id, nombre), 400);
}

// Dibuja la tarjeta del agresor vinculado (datos = valores previos al volver con error)
function renderAgresor(id, nombre, datos = {}) {
    const url = urlBaseMasculinidades.replace(':id', id);
    const lista = document.getElementById('lista-agresores');
    const hijos = esc(datos.hijos_en_comun ?? 0);
    const relacion = esc(datos.relacion_actual ?? 0);
    const desc = esc(datos.descripcion_relacion ?? '');

    const html = `
        <div class="col-md-6" id="agresor-item-${id}">
            <div class="card border-danger border-opacity-25 shadow-sm p-2 d-flex flex-row align-items-center justify-content-between bg-light">
                <div class="small d-flex align-items-center">
                    <a href="${url}" class="text-decoration-none fw-bold text-danger me-2" target="_blank">
                        <span>#${id}</span> - ${esc(nombre)}
                    </a>
                    <button type="button" class="btn btn-sm btn-light border p-1 text-info shadow-sm" onclick="abrirInfoVinculo(${id}, this.dataset.nombre)" data-nombre="${esc(nombre)}">
                        <i class="bi bi-info-circle-fill"></i>
                    </button>
                    <input type="hidden" name="agresores[${id}][hijos_en_comun]" id="hijos_${id}" value="${hijos}">
                    <input type="hidden" name="agresores[${id}][relacion_actual]" id="relacion_${id}" value="${relacion}">
                    <input type="hidden" name="agresores[${id}][descripcion_relacion]" id="desc_${id}" value="${desc}">
                </div>
                <button type="button" class="btn btn-link text-secondary p-0 ms-2" onclick="quitarAgresor(${id})">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>
        </div>
    `;

    lista.insertAdjacentHTML('beforeend', html);
}

function quitarAgresor(id) {
    document.getElementById('agresor-item-' + id)?.remove();
}

document.getElementById('busquedaAgresor')?.addEventListener('keyup', function() {
    let filtro = this.value.toLowerCase();
    document.querySelectorAll('.fila-agresor').forEach(fila => {
        fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? '' : 'none';
    });
});

document.getElementById('infoRelacion')?.addEventListener('change', function() {
    document.getElementById('infoDescContainer').style.display = this.checked ? 'block' : 'none';
});

function abrirInfoVinculo(id, nombre) {
    document.getElementById('infoVinculoId').value = id;
    document.getElementById('infoVinculoNombre').innerText = "Expediente Masculinidades: " + nombre;
    document.getElementById('infoHijos').value = document.getElementById('hijos_' + id).value || 0;

    let relacion = document.getElementById('relacion_' + id).value === "1";
    document.getElementById('infoRelacion').checked = relacion;
    document.getElementById('infoDesc').value = document.getElementById('desc_' + id).value || '';
    document.getElementById('infoDescContainer').style.display = relacion ? 'block' : 'none';

    new bootstrap.Modal(document.getElementById('modalInfoVinculo')).show();
}

function guardarInfoVinculo() {
    let id = document.getElementById('infoVinculoId').value;
    document.getElementById('hijos_' + id).value = document.getElementById('infoHijos').value;
    document.getElementById('relacion_' + id).value = document.getElementById('infoRelacion').checked ? "1" : "0";
    document.getElementById('desc_' + id).value = document.getElementById('infoDesc').value;

    bootstrap.Modal.getInstance(document.getElementById('modalInfoVinculo')).hide();
}

// --- RESTAURAR DATOS CARGADOS SI EL SERVIDOR DEVOLVIÓ ERRORES ---
document.addEventListener('DOMContentLoaded', function () {
    const grupoPrevio = {{ \Illuminate\Support\Js::from(array_values(old('grupo', []))) }};
    grupoPrevio.forEach(familiar => agregarFamiliar(familiar));

    const nombresAgresores = {{ \Illuminate\Support\Js::from($casosMasculinidades->mapWithKeys(fn ($c) => [$c->id => $c->persona->apellido . ', ' . $c->persona->nombre])) }};
    const agresoresPrevios = {{ \Illuminate\Support\Js::from((object) old('agresores', [])) }};
    Object.entries(agresoresPrevios).forEach(([id, datos]) => {
        renderAgresor(parseInt(id), nombresAgresores[id] ?? ('Legajo #' + id), datos);
    });
});
</script>
@endsection