<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\{Bitacora, Cita};
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $desde = $request->input('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', now()->toDateString());

        $citas = Cita::with('cupo', 'estados')
            ->whereHas('cupo', fn ($q) => $q->whereBetween('fecha', [$desde, $hasta]))
            ->get();

        $porEstado = $citas->groupBy('estado')->map->count();
        $atendidas = $porEstado->get('atendida', 0);
        $ausentes = $porEstado->get('ausente', 0);
        $cerradas = $atendidas + $ausentes;

        $ausentismo = $cerradas ? round($ausentes / $cerradas * 100, 1) : null;
        $cumplimiento = $cerradas ? round($atendidas / $cerradas * 100, 1) : null;

        $programacion = $citas
            ->filter(fn ($c) => $c->inicio_registro_at && $c->emision_at)
            ->groupBy('canal')
            ->map(fn ($g) => [
                'cantidad' => $g->count(),
                'segundos' => round($g->avg(fn ($c) => abs($c->emision_at->diffInSeconds($c->inicio_registro_at))), 1),
            ]);

        $esperas = $citas
            ->filter(fn ($c) => $c->llegada_at && $c->estados->firstWhere('estado', 'atendida'))
            ->map(fn ($c) => abs($c->estados->firstWhere('estado', 'atendida')->created_at->diffInMinutes($c->llegada_at)));
        $esperaPromedio = $esperas->count() ? round($esperas->avg(), 1) : null;

        $api = Bitacora::whereBetween('created_at', [$desde . ' 00:00:00', $hasta . ' 23:59:59'])->get();
        $apiTotal = $api->count();
        $apiExitosas = $api->where('resultado', 'exitoso')->count();

        return view('reportes', [
            'desde' => $desde,
            'hasta' => $hasta,
            'total' => $citas->count(),
            'porEstado' => $porEstado,
            'ausentismo' => $ausentismo,
            'cumplimiento' => $cumplimiento,
            'programacion' => $programacion,
            'esperaPromedio' => $esperaPromedio,
            'apiTotal' => $apiTotal,
            'apiExito' => $apiTotal ? round($apiExitosas / $apiTotal * 100, 1) : null,
            'apiMs' => $apiTotal ? round($api->avg('tiempo_ms'), 1) : null,
            'apiRapidas' => $apiTotal ? round($api->where('tiempo_ms', '<=', 200)->count() / $apiTotal * 100, 1) : null,
        ]);
    }
}