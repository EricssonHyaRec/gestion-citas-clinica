<?php

use App\Http\Controllers\Web\{LoginController, CupoController, CitaWebController, ReporteController};
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenteController;


Route::get('/', fn () => redirect('/cupos'));

Route::get('/login', [LoginController::class, 'form'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::middleware(['auth', 'rol:admision,jefatura'])->group(function () {
    Route::get('/cupos', [CupoController::class, 'index']);
    Route::post('/cupos', [CupoController::class, 'store']);
    Route::delete('/cupos/{id}', [CupoController::class, 'destroy']);

    Route::get('/citas', [CitaWebController::class, 'index']);
    Route::post('/citas', [CitaWebController::class, 'store']);
    Route::post('/citas/{id}/estado', [CitaWebController::class, 'estado']);
});

Route::middleware(['auth', 'rol:jefatura'])->group(function () {
    Route::get('/reportes', [ReporteController::class, 'index']);
});

Route::middleware(['auth', 'rol:admision,jefatura'])->group(function () {
    Route::get('/asistente', fn () => view('asistente'))->name('asistente');
    Route::post('/asistente', [AsistenteController::class, 'responder']);
});