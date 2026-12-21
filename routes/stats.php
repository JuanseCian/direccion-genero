<?php
use App\Http\Controllers\stats\StatsController;

Route::prefix('estadisticas')->name('stats.')->group(function () {

    Route::get('/', [StatsController::class, 'dashboard'])->name('dashboard');

    Route::get('/genero', [StatsController::class, 'genero'])->middleware('area:direccion_genero')->name('genero');
    
    
    Route::get('/masculinidades', [StatsController::class, 'masculinidades'])->middleware('area:direccion_genero,masculinidades')->name('masculinidades');
    Route::get('/ive', [StatsController::class, 'ive'])->middleware('area:ive')->name('ive');
    Route::get('/denuncias', [StatsController::class, 'denuncias'])->name('denuncias');

    Route::get('/genero/imprimir', [StatsController::class, 'generoPrint'])->middleware('area:direccion_genero')->name('genero.print');

    });
    Route::get('/estadisticas', function () {
        return view('frontend.stats.index');
    })->name('frontend.stats.index');

    Route::get('/estadisticas/intervenciones',
    [StatsController::class,'intervenciones'])
    ->name('frontend.stats.intervenciones');


    Route::get('/stats/genero/export', [StatsController::class, 'exportGenero'])
        ->middleware('area:direccion_genero')
        ->name('stats.genero.export');

    Route::get('/stats/masculinidades/export', [StatsController::class, 'exportMasculinidades'])
        ->middleware('area:direccion_genero,masculinidades')
        ->name('stats.masculinidades.export');

    Route::get('/stats/ive/export', [StatsController::class, 'exportIve'])
        ->middleware('area:ive')
        ->name('stats.ive.export');
    
    Route::get('/stats/intervenciones/export',
        [StatsController::class,'exportIntervenciones'])
        ->name('stats.intervenciones.export');
