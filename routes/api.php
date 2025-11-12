<?php

use App\Http\Controllers\CapacidadeController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\DiscapacidadeController;
use App\Http\Controllers\EpsController;
use App\Http\Controllers\EstratoController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\EtniasController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\GradoController;
use App\Http\Controllers\HogarDetalleController;
use App\Http\Controllers\MunicipioController;
use App\Http\Controllers\RegimeneController;
use App\Http\Controllers\ReligioneController;
use App\Http\Controllers\RhGruposController;
use App\Http\Controllers\SaludDetalleController;
use App\Http\Controllers\SocialDetalleController;
use App\Http\Controllers\SubsidioController;
use App\Http\Controllers\TipoDocumentoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('departamentos',DepartamentoController::class);
Route::apiResource('eps',EpsController::class);
Route::apiResource('generos',GeneroController::class);
Route::apiResource('grados',GradoController::class);
Route::apiResource('discapacidades',DiscapacidadeController::class);
Route::apiResource('capacidades',CapacidadeController::class);
Route::apiResource('subsidios',SubsidioController::class);
Route::apiResource('regimenes',RegimeneController::class);
Route::apiResource('tipo_documentos',TipoDocumentoController::class);
Route::apiResource('rh_grupos',RhGruposController::class);
Route::apiResource('estratos',EstratoController::class);
Route::apiResource('religiones',ReligioneController::class);
Route::apiResource('etnias',EtniasController::class);
Route::apiResource('municipios',MunicipioController::class);
Route::apiResource('estudiantes',EstudianteController::class);
Route::apiResource('social_detalles',SocialDetalleController::class);
Route::apiResource('hogar_detalles',HogarDetalleController::class);
Route::apiResource('salud-detalles',SaludDetalleController::class);