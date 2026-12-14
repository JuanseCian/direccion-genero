{{--
    Encabezado de formularios de alta (Género, Masculinidades, IVE).
    - Leyenda de campos obligatorios y resumen de errores devueltos por el servidor.
    - La marca en rojo de cada campo y el desplazamiento al primer error los hace
      el script global partials/validacion-formularios (incluido en los layouts).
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
