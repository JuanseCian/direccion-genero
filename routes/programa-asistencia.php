<?php
    Route::resource(
        'backend/programas-asistencia',
        App\Http\Controllers\backend\ProgramaAsistenciaController::class
        )->names('backend.programas-asistencia');