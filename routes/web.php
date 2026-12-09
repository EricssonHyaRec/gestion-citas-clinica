<?php

use App\Http\Controllers\Web\{LoginController, CupoController, CitaWebController, ReporteController, ExportController, DerivacionController};
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenteController;
use App\Http\Controllers\Api\CitaController;


Route::get('/', fn () => redirect('/cupos'));

Route::get('/login', [LoginController::class, 'form'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::middleware(['auth', 'rol:admision,jefatura', 'bitacora'])->group(function () {
    Route::get('/cupos', [CupoController::class, 'index']);
    Route::post('/cupos', [CupoController::class, 'store']);
    Route::delete('/cupos/{id}', [CupoController::class, 'destroy']);

    Route::get('/citas', [CitaWebController::class, 'index']);
    Route::post('/citas', [CitaWebController::class, 'store']);
    Route::post('/citas/{id}/estado', [CitaWebController::class, 'estado']);
    Route::post('/citas/{id}/reprogramar', [CitaController::class, 'reprogramar']);

    Route::get('/derivaciones', [DerivacionController::class, 'index']);
    Route::post('/derivaciones/{id}/iniciar', [DerivacionController::class, 'iniciar']);
    Route::post('/derivaciones/{id}/finalizar', [DerivacionController::class, 'finalizar']);
});

Route::middleware(['auth', 'rol:jefatura'])->group(function () {
    Route::get('/reportes', [ReporteController::class, 'index']);
    Route::get('/reportes/exportar/{tipo}', ExportController::class)->where('tipo', 'citas|tramites|mensajes|derivaciones');
});

// Asistente público: el usuario se identifica con su DNI y el código de la cita (RF-11)
Route::get('/asistente', fn () => view('asistente'))->name('asistente');
Route::post('/asistente', [AsistenteController::class, 'responder'])->middleware(['throttle:40,1', 'bitacora']);