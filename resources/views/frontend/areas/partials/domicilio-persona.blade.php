{{--
    Domicilio de la persona (solo lectura; se edita en la ficha de la persona).

    Parámetros:
    - persona    (opcional) Persona cuyo domicilio se muestra al cargar.
    - conBarrio  (opcional, default false) agrega el barrio de la persona al texto.
    - select     (opcional) selector CSS del <select> de persona. Si se indica, el domicilio
                 se actualiza al cambiar la persona, leyendo de cada <option> los atributos
                 data-domicilio y data-barrio.
--}}
@php
    $conBarrio = $conBarrio ?? false;
    $persona = $persona ?? null;
    $campoId = 'domicilio-persona-' . uniqid();

    $textoDomicilio = function ($domicilio, $barrio) use ($conBarrio) {
        $partes = array_filter([trim((string) $domicilio)]);
        if ($conBarrio && trim((string) $barrio) !== '') {
            $partes[] = 'Barrio ' . trim($barrio);
        }
        return implode(' — ', $partes);
    };
@endphp

<label class="form-label fw-bold" for="{{ $campoId }}">Domicilio</label>
<div class="input-group">
    <span class="input-group-text bg-light"><i class="bi bi-geo-alt text-danger"></i></span>
    <input type="text"
           id="{{ $campoId }}"
           class="form-control bg-light"
           value="{{ $persona ? $textoDomicilio($persona->domicilio, $persona->barrio?->nombre) : '' }}"
           placeholder="{{ $persona || !empty($select) ? 'Sin domicilio cargado' : 'Seleccione una persona' }}"
           readonly
           tabindex="-1">
    @if($persona)
        <a href="{{ route('personas.edit', $persona->id) }}"
           target="_blank"
           class="btn btn-outline-secondary"
           title="Editar domicilio en la ficha de la persona">
            <i class="bi bi-pencil"></i>
        </a>
    @endif
</div>
<small class="text-muted">Dato tomado de la ficha de la persona.</small>

@if(!empty($select))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.querySelector(@js($select));
    const campo = document.getElementById(@js($campoId));
    if (!select || !campo) return;

    const conBarrio = @js($conBarrio);

    function actualizarDomicilio() {
        const opcion = select.selectedOptions[0];
        if (!opcion || !opcion.value) {
            campo.value = '';
            campo.placeholder = 'Seleccione una persona';
            return;
        }
        const partes = [];
        if ((opcion.dataset.domicilio || '').trim()) partes.push(opcion.dataset.domicilio.trim());
        if (conBarrio && (opcion.dataset.barrio || '').trim()) partes.push('Barrio ' + opcion.dataset.barrio.trim());
        campo.value = partes.join(' — ');
        campo.placeholder = 'Sin domicilio cargado';
    }

    // Select2 dispara "change" vía jQuery; el select nativo, como evento normal
    if (window.jQuery) {
        jQuery(select).on('change', actualizarDomicilio);
    } else {
        select.addEventListener('change', actualizarDomicilio);
    }
    actualizarDomicilio();
});
</script>
@endif
