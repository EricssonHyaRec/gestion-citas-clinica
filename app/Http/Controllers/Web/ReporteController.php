<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\{Bitacora, Cita, CitaEstado, Derivacion, Mensaje};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    /** Meta de tiempo de respuesta del panel (ms). */
    public const META_MS = 200;

    public function index(Request $request)
    {
        [$desde, $hasta] = $this->periodo($request);
        $ini = $desde . ' 00:00:00';
        $fin = $hasta . ' 23:59:59';

        // Todo se calcula con consultas agregadas: no se cargan filas en memoria (RM-04).
        $citas = fn () => Cita::whereHas('cupo', fn ($q) => $q->whereBetween('fecha', [$desde, $hasta]));

        $porEstado = $citas()->select('estado', DB::raw('count(*) as n'))->groupBy('estado')->pluck('n', 'estado');
        $porCanal  = $citas()->select('canal', DB::raw('count(*) as n'))->groupBy('canal')->pluck('n', 'canal');

        $reprogramaciones = CitaEstado::where('estado', 'reprogramada')->whereBetween('created_at', [$ini, $fin])->count();

        $segundos = $this->segundosEntre('emision_at', 'inicio_registro_at');
        $programacion = $citas()
            ->whereNotNull('inicio_registro_at')->whereNotNull('emision_at')
            ->select('canal', DB::raw('count(*) as cantidad'), DB::raw("avg($segundos) as segundos"))
            ->groupBy('canal')->get()
            ->mapWithKeys(fn ($r) => [$r->canal => ['cantidad' => (int) $r->cantidad, 'segundos' => round(abs((float) $r->segundos), 1)]]);

        $meta = self::META_MS;
        $api = Bitacora::whereBetween('created_at', [$ini, $fin])->selectRaw(
            "count(*) as total,
             coalesce(sum(case when resultado = 'exitoso' then 1 else 0 end), 0) as exitosas,
             avg(tiempo_ms) as ms,
             coalesce(sum(case when tiempo_ms <= $meta then 1 else 0 end), 0) as rapidas"
        )->first();
        $apiTotal = (int) $api->total;

        // Registro de conversaciones y derivaciones al personal (RM-02, RF-15)
        $mensajes = Mensaje::whereBetween('recibido_at', [$ini, $fin])->selectRaw(
            'count(*) as total, count(distinct conversacion) as conversaciones, avg(respuesta_ms) as ms'
        )->first();
        $derivaciones = Derivacion::whereBetween('solicitada_at', [$ini, $fin])->selectRaw(
            "count(*) as total,
             coalesce(sum(case when fin_atencion_at is null then 1 else 0 end), 0) as pendientes"
        )->first();

        return view('reportes', [
            'desde' => $desde,
            'hasta' => $hasta,
            'total' => $porEstado->sum(),
            'porEstado' => $porEstado,
            'porCanal' => $porCanal,
            'reprogramaciones' => $reprogramaciones,
            'programacion' => $programacion,
            'apiTotal' => $apiTotal,
            'apiExito' => $apiTotal ? round($api->exitosas / $apiTotal * 100, 1) : null,
            'apiMs' => $apiTotal ? round((float) $api->ms, 1) : null,
            'apiRapidas' => $apiTotal ? round($api->rapidas / $apiTotal * 100, 1) : null,
            'metaMs' => $meta,
            'convMensajes' => (int) $mensajes->total,
            'convConversaciones' => (int) $mensajes->conversaciones,
            'convMs' => $mensajes->total ? round((float) $mensajes->ms, 1) : null,
            'derivTotal' => (int) $derivaciones->total,
            'derivPendientes' => (int) $derivaciones->pendientes,
        ]);
    }

    /** Fechas del filtro: si vienen mal escritas se usa el mes en curso. */
    public static function periodo(Request $request): array
    {
        $v = validator($request->all(), ['desde' => 'nullable|date', 'hasta' => 'nullable|date']);
        $desde = $v->fails() || !$request->filled('desde') ? now()->startOfMonth()->toDateString() : date('Y-m-d', strtotime($request->input('desde')));
        $hasta = $v->fails() || !$request->filled('hasta') ? now()->toDateString() : date('Y-m-d', strtotime($request->input('hasta')));

        return [$desde, $hasta];
    }

    /** Diferencia en segundos entre dos columnas de fecha, según el motor de base de datos. */
    private function segundosEntre(string $fin, string $inicio): string
    {
        return match (DB::connection()->getDriverName()) {
            'pgsql'  => "extract(epoch from ($fin - $inicio))",
            'mysql', 'mariadb' => "timestampdiff(second, $inicio, $fin)",
            default  => "(strftime('%s', $fin) - strftime('%s', $inicio))",
        };
    }
}
