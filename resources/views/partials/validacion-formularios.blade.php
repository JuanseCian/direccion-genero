{{--
    Validación visual global de formularios (incluido en los layouts frontend y backend).

    1. Antes de enviar: cuando el navegador detecta un campo inválido (required, minlength,
       min/max, email...), en lugar de su globo nativo se marca el campo en rojo con un
       mensaje en español debajo, y se lleva al usuario al primer campo con error.
    2. Al volver del servidor con errores de validación: se marcan los campos con error
       (aunque la vista no tenga @error) y se lleva al usuario al primero. Si el campo
       está dentro de un modal, el modal se vuelve a abrir.

    Para excluir un formulario: agregarle el atributo data-sin-validacion.
--}}
<style>
    /* Asterisco de campo obligatorio: <span class="obligatorio">*</span> */
    .obligatorio { color: #dc3545; font-weight: 700; margin-left: 2px; }

    /* Select2 en estado de error */
    .is-invalid + .select2-container .select2-selection {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15) !important;
    }
    .is-invalid ~ .invalid-feedback { display: block; }

    /* Destello para guiar la vista al campo con error */
    @keyframes campo-error-destello {
        0%, 100% { box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15); }
        50%      { box-shadow: 0 0 0 0.45rem rgba(220, 53, 69, 0.35); }
    }
    .campo-error-destello { animation: campo-error-destello 0.6s ease-in-out 2; }
</style>

<script>
(function () {
    'use strict';

    // ---------- Mensajes en español según el tipo de error ----------
    function mensajePara(campo) {
        const v = campo.validity;
        if (v.valueMissing) {
            if (campo.type === 'checkbox') return 'Debe marcar esta opción.';
            if (campo.tagName === 'SELECT' || campo.type === 'radio') return 'Debe seleccionar una opción.';
            return 'Este campo es obligatorio.';
        }
        if (v.tooShort) return `Debe tener al menos ${campo.minLength} caracteres (tiene ${campo.value.length}).`;
        if (v.tooLong) return `No debe superar los ${campo.maxLength} caracteres.`;
        if (v.typeMismatch) {
            if (campo.type === 'email') return 'Ingrese un correo electrónico válido.';
            if (campo.type === 'url') return 'Ingrese una dirección web válida.';
            return 'El formato no es válido.';
        }
        if (v.badInput) return campo.type === 'number' ? 'Ingrese un número válido.' : 'El valor no es válido.';
        if (v.rangeUnderflow) return `El valor debe ser mayor o igual a ${campo.min}.`;
        if (v.rangeOverflow) return `El valor debe ser menor o igual a ${campo.max}.`;
        if (v.stepMismatch) return 'El valor no es válido.';
        if (v.patternMismatch) return campo.title || 'El formato no es válido.';
        return campo.validationMessage || 'Revise este campo.';
    }

    // ---------- Marcar / limpiar ----------
    function contenedorFeedback(campo) {
        // En checks y radios el mensaje va dentro del .form-check; en el resto, en el contenedor del campo
        return campo.closest('.form-check') || campo.closest('.input-group')?.parentElement || campo.parentElement;
    }

    function marcarError(campo, mensaje) {
        campo.classList.add('is-invalid');
        const contenedor = contenedorFeedback(campo);
        let fb = contenedor.querySelector(':scope > .invalid-feedback');
        if (!fb) {
            fb = document.createElement('div');
            fb.className = 'invalid-feedback';
            contenedor.appendChild(fb);
        }
        fb.textContent = mensaje;
        fb.style.display = 'block';
    }

    function limpiarError(campo) {
        if (!campo || !campo.classList || !campo.classList.contains('is-invalid')) return;
        if (campo.validity && !campo.validity.valid) {
            // Sigue inválido: actualizamos el mensaje (ej. faltan caracteres)
            marcarError(campo, mensajePara(campo));
            return;
        }
        campo.classList.remove('is-invalid');
        const fb = contenedorFeedback(campo).querySelector(':scope > .invalid-feedback');
        if (fb) fb.style.display = '';
    }

    // ---------- Llevar al usuario al campo ----------
    function elementoVisible(campo) {
        const sig = campo.nextElementSibling;
        return sig && sig.classList.contains('select2-container') ? sig : campo;
    }

    function irAlCampo(campo) {
        const mostrar = () => {
            const visible = elementoVisible(campo);
            visible.scrollIntoView({ behavior: 'smooth', block: 'center' });

            const resaltar = visible.querySelector('.select2-selection') || visible;
            resaltar.classList.remove('campo-error-destello');
            void resaltar.offsetWidth; // reinicia la animación
            resaltar.classList.add('campo-error-destello');

            setTimeout(() => {
                if (window.jQuery && jQuery(campo).data('select2')) {
                    jQuery(campo).select2('open');
                } else {
                    campo.focus({ preventScroll: true });
                }
            }, 450);
        };

        // Si el campo está en un modal cerrado, lo abrimos primero
        const modal = campo.closest('.modal');
        if (modal && !modal.classList.contains('show') && window.bootstrap) {
            modal.addEventListener('shown.bs.modal', mostrar, { once: true });
            bootstrap.Modal.getOrCreateInstance(modal).show();
        } else {
            mostrar();
        }
    }

    function avisar(texto) {
        if (typeof Toast !== 'undefined') {
            Toast.fire({ icon: 'error', title: texto, timer: 3500 });
        }
    }

    // ---------- 1. Validación al enviar (reemplaza el globo del navegador) ----------
    let primerInvalido = null;

    document.addEventListener('invalid', function (e) {
        const campo = e.target;
        if (campo.closest('form[data-sin-validacion]')) return;

        e.preventDefault(); // oculta el globo nativo
        marcarError(campo, mensajePara(campo));

        // El navegador dispara "invalid" para cada campo, en orden: guiamos al primero
        if (!primerInvalido) {
            primerInvalido = campo;
            setTimeout(() => {
                irAlCampo(primerInvalido);
                avisar('Complete los campos marcados en rojo.');
                primerInvalido = null;
            }, 0);
        }
    }, true);

    // Al corregir, se quita la marca
    document.addEventListener('input', e => limpiarError(e.target), true);
    document.addEventListener('change', e => limpiarError(e.target), true);

    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery) {
            // Select2 dispara "change" por jQuery, no como evento nativo
            jQuery(document).on('change', 'select', function () { limpiarError(this); });
        }

        // ---------- 2. Errores devueltos por el servidor ----------
        const errores = {{ \Illuminate\Support\Js::from(isset($errors) ? $errors->getMessages() : []) }};
        const claves = Object.keys(errores);
        if (!claves.length) return;

        const camposConError = [];
        claves.forEach(function (clave) {
            const campo = buscarCampo(clave);
            if (!campo) return;
            if (!campo.classList.contains('is-invalid') || !contenedorFeedback(campo).querySelector(':scope > .invalid-feedback')) {
                marcarError(campo, errores[clave][0]);
            } else {
                campo.classList.add('is-invalid');
            }
            camposConError.push(campo);
        });

        // También contamos los que la vista ya marcó con la directiva de error de Blade
        document.querySelectorAll('form .is-invalid').forEach(c => camposConError.includes(c) || camposConError.push(c));
        if (!camposConError.length) return;

        // El primero según el orden en la página
        camposConError.sort((a, b) => a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1);
        setTimeout(() => irAlCampo(camposConError[0]), 300);
    });

    // "grupo.0.nombre" -> name="grupo[0][nombre]"; "medida_id" -> name="medida_id[]"
    function buscarCampo(clave) {
        const partes = clave.split('.');
        const nombre = partes[0] + partes.slice(1).map(p => `[${p}]`).join('');
        const candidatos = [nombre, nombre + '[]', partes[0] + '[]'];
        for (const n of candidatos) {
            const campos = document.querySelectorAll(`form [name="${CSS.escape(n)}"]`);
            for (const c of campos) {
                if (c.type !== 'hidden') return c;
            }
        }
        return null;
    }
})();
</script>
