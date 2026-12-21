<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProdenyaMarcasController;
use App\Http\Controllers\PersonaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Autocompletado de datos personales (lo usa Entramados al cargar un legajo): sin clave, con límite.
Route::middleware('throttle:30,1')->get('/persona/{dni}', [PersonaController::class, 'buscarPorDni']);

// Áreas en las que tiene casos cada DNI (IVE, Género, Masculinidades): exige la clave en el encabezado API-KEY.
Route::middleware(['api.key', 'throttle:60,1'])->post('/personas/buscar-varios', [PersonaController::class, 'buscarVariosDni']);

// Marcas de víctima, agresor (y de IVE, si está habilitado) por DNI, para el legajo de Prodenya: exige la clave.
Route::middleware(['api.key', 'throttle:60,1'])->post('/prodenya/marcas', ProdenyaMarcasController::class);
