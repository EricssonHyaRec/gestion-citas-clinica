<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Especialidad, Profesional, Cupo};

class CatalogoController extends Controller
{
    public function especialidades()
    {
        return Especialidad::orderBy('nombre')->get();
    }

    public function profesionales($especialidadId)
    {
        return Profesional::where('especialidad_id', $especialidadId)->get();
    }

    public function cupos($profesionalId)
    {
        return Cupo::where('profesional_id', $profesionalId)
            ->where('estado', 'libre')
            ->where('fecha', '>=', now()->toDateString())
            ->orderBy('fecha')->orderBy('hora')->get();
    }
}