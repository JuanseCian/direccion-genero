{{--
    Validación de formularios de alta (Género, Masculinidades, IVE).

    Uso: incluir este partial dentro del <form data-validar ...>.
    - Muestra un aviso general si el servidor devolvió errores.
    - Los campos con atributo `required` se validan antes de enviar:
      se marcan en rojo con un mensaje debajo, en lugar del aviso del navegador.
    - Los campos obligatorios se señalan en el label con <span class="obligatorio">*</span>.
--}}

<p class="small text-muted mb-3">
    Los campos marcados con <span class="obligatorio">*</span> son obligatorios.
</p>

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-4" id="resumen-errores">
        <div class="d-flex">
            <i class="bi bi-exclamation-octagon-fill me-3 fs-4"></i>
            <div>
                <h6 class="fw-bold mb-1">No se pudo guardar. Revisá los campos marcados en rojo:</h6>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

@once
<style>
    .obligatorio { color: #dc3545; font-weight: 700; margin-left: 2px; }

    /* Select2 en estado de error */
    .is-invalid + .select2-container--bootstrap-5 .select2-selection {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15) !important;
    }
    .is-invalid ~ .invalid-feedback { display: block; }
</style>

<script>
(function () {
    const MENSAJE_OBLIGATORIO = 'Este campo es obligatorio.';

    function estaVacio(campo) {
        if (campo.type === 'checkbox' || campo.type === 'radio') return !campo.checked;
        if (campo.multiple) return campo.selectedOptions.length === 0;
        return String(campo.value ?? '').trim() === '';
    }

    function feedbackDe(campo) {
        const contenedor = campo.parentElement;
        let fb = contenedor.querySelector(':scope > .invalid-feedback');
        if (!fb) {
            fb = document.createElement('div');
            fb.className = 'invalid-feedback';
            contenedor.appendChild(fb);
        }
        return fb;
    }

    function marcarError(campo, mensaje) {
        campo.classList.add('is-invalid');
        feedbackDe(campo).textContent = mensaje;
    }

    function limpiarError(campo) {
        if (campo.classList.contains('is-invalid') && !estaVacio(campo)) {
            campo.classList.remove('is-invalid');
        }
    }

    function enfocar(campo) {
        const visible = campo.nextElementSibling?.classList.contains('select2-container')
            ? campo.nextElementSibling
            : campo;
        visible.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (window.jQuery && jQuery(campo).data('select2')) {
            setTimeout(() => jQuery(campo).select2('open'), 300);
        } else {
            campo.focus({ preventScroll: true });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-validar]').forEach(function (form) {
            // Desactivamos el globo del navegador: mostramos nuestro propio mensaje
            form.setAttribute('novalidate', 'novalidate');

            form.addEventListener('submit', function (e) {
                let primero = null;
                form.querySelectorAll('[required]').forEach(function (campo) {
                    if (campo.disabled) return;
                    if (estaVacio(campo)) {
                        marcarError(campo, MENSAJE_OBLIGATORIO);
                        primero = primero || campo;
                    }
                });

                if (primero) {
                    e.preventDefault();
                    enfocar(primero);
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({ icon: 'error', title: 'Completá los campos obligatorios marcados en rojo.' });
                    }
                }
            });

            // Al corregir un campo se quita la marca de error
            form.addEventListener('input', e => limpiarError(e.target));
            form.addEventListener('change', e => limpiarError(e.target));
            if (window.jQuery) {
                // Select2 dispara "change" vía jQuery, no como evento nativo
                jQuery(form).on('change', 'select', function () { limpiarError(this); });
            }
        });

        // Si el servidor devolvió errores, llevamos al usuario al primer campo con error
        const primerError = document.querySelector('form[data-validar] .is-invalid');
        if (primerError) {
            const visible = primerError.nextElementSibling?.classList.contains('select2-container')
                ? primerError.nextElementSibling
                : primerError;
            setTimeout(() => visible.scrollIntoView({ behavior: 'smooth', block: 'center' }), 300);
        }
    });
})();
</script>
@endonce
