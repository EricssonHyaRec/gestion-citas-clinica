<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\{Bitacora, Cita, CitaEstado};
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $desde = $request->input('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', now()->toDateString());

        $citas = Cita::whereHas('cupo', fn ($q) => $q->whereBetween('fecha', [$desde, $hasta]))->get();

        $porEstado = $citas->groupBy('estado')->map->count();
        $porCanal  = $citas->groupBy('canal')->map->count();

        $reprogramaciones = CitaEstado::where('estado', 'reprogramada')
            ->whereBetween('created_at', [$desde . ' 00:00:00', $hasta . ' 23:59:59'])->count();

        $programacion = $citas
            ->filter(fn ($c) => $c->inicio_registro_at && $c->emision_at)
            ->groupBy('canal')
            ->map(fn ($g) => [
                'cantidad' => $g->count(),
                'segundos' => round($g->avg(fn ($c) => abs($c->emision_at->diffInSeconds($c->inicio_registro_at))), 1),
            ]);

        $api = Bitacora::whereBetween('created_at', [$desde . ' 00:00:00', $hasta . ' 23:59:59'])->get();
        $apiTotal = $api->count();
        $apiExitosas = $api->where('resultado', 'exitoso')->count();

        return view('reportes', [
            'desde' => $desde,
            'hasta' => $hasta,
            'total' => $citas->count(),
            'porEstado' => $porEstado,
            'porCanal' => $porCanal,
            'reprogramaciones' => $reprogramaciones,
            'programacion' => $programacion,
            'apiTotal' => $apiTotal,
            'apiExito' => $apiTotal ? round($apiExitosas / $apiTotal * 100, 1) : null,
            'apiMs' => $apiTotal ? round($api->avg('tiempo_ms'), 1) : null,
            'apiRapidas' => $apiTotal ? round($api->where('tiempo_ms', '<=', 200)->count() / $apiTotal * 100, 1) : null,
        ]);
    }
}