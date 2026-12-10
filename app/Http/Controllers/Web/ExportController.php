<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\{Cita, Derivacion, Mensaje, Tramite};
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Exportación de registros a CSV para el análisis de la investigación (solo jefatura). */
class ExportController extends Controller
{
    private const TIPOS = ['citas', 'tramites', 'mensajes', 'derivaciones'];

    public function __invoke(Request $request, string $tipo): StreamedResponse
    {
        abort_unless(in_array($tipo, self::TIPOS, true), 404);

        [$desde, $hasta] = ReporteController::periodo($request);
        $ini = $desde . ' 00:00:00';
        $fin = $hasta . ' 23:59:59';

        [$cabecera, $filas] = match ($tipo) {
            'citas'        => $this->citas($desde, $hasta),
            'tramites'     => $this->tramites($ini, $fin),
            'mensajes'     => $this->mensajes($ini, $fin),
            'derivaciones' => $this->derivaciones($ini, $fin),
        };

        $nombre = "{$tipo}_{$desde}_{$hasta}.csv";

        return response()->streamDownload(function () use ($cabecera, $filas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM: Excel abre bien las tildes
            fputcsv($out, $cabecera, ',', '"', '\\');
            foreach ($filas as $fila) {
                fputcsv($out, array_map([$this, 'celda'], $fila), ',', '"', '\\');
            }
            fclose($out);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Evita la inyección de fórmulas al abrir el CSV en Excel. */
    private function celda($valor): string
    {
        $t = (string) ($valor ?? '');
        return ($t !== '' && str_contains('=+-@', $t[0]) && !is_numeric($t)) ? "'" . $t : $t;
    }

    // Sin DNI ni nombres: solo los datos necesarios para el análisis (minimización de datos).
    private function citas(string $desde, string $hasta): array
    {
        $filas = Cita::with('cupo.profesional.especialidad')
            ->whereHas('cupo', fn ($q) => $q->whereBetween('fecha', [$desde, $hasta]))
            ->orderBy('id')->lazy()
            ->map(fn ($c) => [
                $c->codigo, $c->cupo->fecha, substr($c->cupo->hora, 0, 5), $c->cupo->profesional->especialidad->nombre,
                $c->canal, $c->estado, $c->periodo, $c->inicio_registro_at, $c->emision_at,
                ($c->inicio_registro_at && $c->emision_at) ? abs($c->emision_at->getTimestamp() - $c->inicio_registro_at->getTimestamp()) : '',
            ]);

        return [['codigo', 'fecha', 'hora', 'servicio', 'canal', 'estado', 'periodo', 'inicio_registro', 'emision', 'segundos_registro'], $filas];
    }

    private function tramites(string $ini, string $fin): array
    {
        $filas = Tramite::whereBetween('inicio_at', [$ini, $fin])->orderBy('id')->lazy()
            ->map(fn ($t) => [$t->id, $t->tipo, $t->canal, $t->cita_id, $t->inicio_at, $t->termino_at, $t->duracion_seg, $t->periodo]);

        return [['id', 'tipo', 'canal', 'cita_id', 'inicio', 'termino', 'duracion_seg', 'periodo'], $filas];
    }

    private function mensajes(string $ini, string $fin): array
    {
        $filas = Mensaje::whereBetween('recibido_at', [$ini, $fin])->orderBy('id')->lazy()
            ->map(fn ($m) => [$m->id, $m->conversacion, $m->origen, $m->paso_previo, $m->mensaje, $m->intencion_identificada,
                $m->intencion_activa, $m->recibido_at, $m->respondido_at, $m->respuesta_ms, $m->periodo, $m->asistido_ia ? 1 : 0]);

        return [['id', 'conversacion', 'origen', 'paso_previo', 'mensaje', 'intencion_identificada', 'intencion_activa',
            'recibido', 'respondido', 'respuesta_ms', 'periodo', 'asistido_ia'], $filas];
    }

    private function derivaciones(string $ini, string $fin): array
    {
        $filas = Derivacion::whereBetween('solicitada_at', [$ini, $fin])->orderBy('id')->lazy()
            ->map(fn ($d) => [$d->id, $d->conversacion, $d->motivo, $d->atendida_por, $d->solicitada_at,
                $d->inicio_atencion_at, $d->fin_atencion_at,
                ($d->inicio_atencion_at && $d->fin_atencion_at) ? abs($d->fin_atencion_at->getTimestamp() - $d->inicio_atencion_at->getTimestamp()) : '',
                $d->periodo]);

        return [['id', 'conversacion', 'motivo', 'atendida_por', 'solicitada', 'inicio_atencion', 'fin_atencion', 'segundos_atencion', 'periodo'], $filas];
    }
}
