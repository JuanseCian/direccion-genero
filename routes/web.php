<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdjuntoController;
use App\Http\Controllers\frontend\IveCasoController;
use App\Http\Controllers\frontend\DireccionGeneroController;
use App\Http\Controllers\frontend\MasculinidadesCasoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', '/login');

Route::middleware(['auth','activo'])->get('/home', function () {
    return 'Login funcionando ✔';
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth','activo','verified'])->name('dashboard');

Route::middleware(['auth','activo'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//panel de admin
Route::middleware(['auth','activo','admin'])->group(function () {

    Route::view('/admin/panel', 'admin.panel')->name('admin.panel');

});
// El permiso por área de cada adjunto se controla en AdjuntoController::descargar.
Route::get('adjuntos/{id}/descargar', [AdjuntoController::class, 'descargar'])
    ->middleware(['auth','activo'])
    ->name('adjuntos.descargar');
//busqueda
Route::get('/buscar', [App\Http\Controllers\PersonaController::class, 'index'])
    ->name('buscar')
    ->middleware(['auth','activo']);
Route::get('/ive/caso/{id}/descargar', [IveCasoController::class, 'descargarWord'])
    ->middleware(['auth','activo','area:ive'])
    ->name('ive.descargar');

Route::get('/genero/caso/{id}/descargar', [DireccionGeneroController::class, 'descargarWord'])
    ->middleware(['auth','activo','area:direccion_genero'])
    ->name('genero.descargar');

Route::get('/masculinidades/caso/{id}/descargar', [MasculinidadesCasoController::class, 'descargarWord'])
    ->middleware(['auth','activo','area:direccion_genero,masculinidades'])
    ->name('masculinidades.descargar');


require __DIR__.'/auth.php';


//Rutas de Front/para usuarios comunes o administradores
//rutas home
require __DIR__.'/home.php';
//rutas manuales
require __DIR__.'/manuales.php';
//rutas admin
require __DIR__.'/admin.php';
//rutas genero y masculinidades
Route::middleware(['auth','activo','area:direccion_genero'])->group(function () {

    require __DIR__.'/genero.php';

});
//Masculinidades: con el área propia o con la de Dirección de Género
Route::middleware(['auth','activo','area:direccion_genero,masculinidades'])->group(function () {

    require __DIR__.'/masculinidades.php';

});
//rutas ive
Route::middleware(['auth','activo','area:ive'])->group(function () {

    require __DIR__.'/ive.php';

});
//Todo lo que sigue exige sesión iniciada y usuario activo. Las rutas de cada área
//suman además su permiso de área dentro de stats.php e intervenciones.php.
Route::middleware(['auth','activo'])->group(function () {

//rutas personas
require __DIR__.'/personas.php';
//rutas stats
require __DIR__.'/stats.php';
//rutas intervenciones
require __DIR__.'/intervenciones.php';
//rutas de denuncias
require __DIR__.'/denuncias.php';


//Rutas de Back/para administradores
//rutas barrio
require __DIR__.'/barrio.php';
//rutas localidad
require __DIR__.'/localidades.php';
//rutas zona barrio
require __DIR__.'/zonas.php';
//rutas provincia
require __DIR__.'/provincia.php';
//rutas estado civil
require __DIR__.'/estado-civil.php';
//rutas nivel estudio
require __DIR__.'/nivel-estudio.php';
//rutas encargado
require __DIR__.'/encargado.php';
//rutas espacios grupales
require __DIR__.'/espaciogrupal.php';
//rutas medidas cautelares
require __DIR__.'/medidas-cautelares.php';
//rutas programas de asistencia
require __DIR__.'/programa-asistencia.php';
//rutas situaciones habitacionales
require __DIR__.'/situacion-habitacional.php';
//rutas situaciones sanitarias
require __DIR__.'/situacion-sanitaria.php';
//rutas tipo de violencia
require __DIR__.'/tipo-violencia.php';
//rutas tipo de intervencion
require __DIR__.'/tipointervencion.php';
//rutas tipos de papelera
require __DIR__.'/papelera.php';

});


//Llama API de entramados (solo con sesión iniciada: usa la clave de Género)
Route::middleware(['auth', 'activo', 'throttle:30,1'])->get('/api/consultar-dni/{dni}', function ($dni) {

    $response = Http::withHeaders([
        'API-KEY' => env('API_KEY')
    ])->get(env('ENTRAMADOS_API_URL') . '/legajo/' . $dni);

    return $response->json();
});


