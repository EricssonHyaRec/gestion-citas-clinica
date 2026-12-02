<?php


use App\Http\Controllers\Api\{AuthController, CatalogoController, CitaController};
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenteController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/registro', [AuthController::class, 'registro']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', fn (\Illuminate\Http\Request $r) => $r->user());

    Route::get('/especialidades', [CatalogoController::class, 'especialidades']);
    Route::get('/especialidades/{id}/profesionales', [CatalogoController::class, 'profesionales']);
    Route::get('/profesionales/{id}/cupos', [CatalogoController::class, 'cupos']);

    Route::get('/citas', [CitaController::class, 'index']);
    Route::post('/citas', [CitaController::class, 'store']);
    Route::post('/citas/{id}/cancelar', [CitaController::class, 'cancelar']);

    Route::post('/asistente', [AsistenteController::class, 'responder']);
});