<?php

namespace App\Services;

use App\Models\{Cita, CitaEstado, Cupo, Paciente};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
class CitaService
{
    public function reservar(Paciente $paciente, int $cupoId, ?int $userId, string $canal, $inicio = null): Cita
    {
        $inicio = $inicio ?? now();

        if (!in_array($canal, Cita::CANALES, true)) {
        throw new \InvalidArgumentException("Canal no válido: $canal");
        }

        return DB::transaction(function () use ($paciente, $cupoId, $userId, $canal, $inicio) {
            $cupo = Cupo::with('profesional')->lockForUpdate()->findOrFail($cupoId);

            if ($cupo->estado !== 'libre') {
                abort(409, 'El cupo ya no está disponible');
            }

            $duplicada = Cita::where('paciente_id', $paciente->id)
                ->whereIn('estado', ['programada', 'confirmada'])
                ->whereHas('cupo', fn ($q) => $q->where('fecha', $cupo->fecha)
                    ->whereHas('profesional', fn ($p) => $p->where('especialidad_id', $cupo->profesional->especialidad_id)))
                ->exists();

            if ($duplicada) {
                abort(409, 'El paciente ya tiene una cita en esa especialidad ese día');
            }

            $cita = Cita::create([
                'codigo' => 'CIT-' . strtoupper(Str::random(8)),
                'paciente_id' => $paciente->id,
                'cupo_id' => $cupo->id,
                'estado' => 'programada',
                'canal' => $canal,
                'registrada_por' => $userId,
                'inicio_registro_at' => $inicio,
                'emision_at' => now(),
            ]);

            $cupo->update(['estado' => 'ocupado']);
            CitaEstado::create(['cita_id' => $cita->id, 'estado' => 'programada']);

            return $cita;
        });
    }
    /** Próximos cupos libres de un servicio (futuros), opcionalmente desde una fecha. */
    public function cuposLibres(int $especialidadId, ?string $desde = null, int $limite = 5, ?int $excluirCupoId = null)
    {
        $hoy = now()->toDateString();
        $desde = ($desde && $desde > $hoy) ? $desde : $hoy;

        return Cupo::with('profesional')
            ->where('estado', 'libre')
            ->whereHas('profesional', fn ($p) => $p->where('especialidad_id', $especialidadId))
            ->where('fecha', '>=', $desde)
            ->where(fn ($q) => $q->where('fecha', '>', $hoy)->orWhere('hora', '>', now()->format('H:i:s')))
            ->when($excluirCupoId, fn ($q) => $q->where('id', '!=', $excluirCupoId))
            ->orderBy('fecha')->orderBy('hora')
            ->limit($limite)->get();
    }

/** RF-12: cambia la cita a otro cupo libre del mismo servicio y libera el anterior. */
    public function reprogramar(Cita $cita, int $nuevoCupoId, ?int $userId = null): Cita
    {
        return DB::transaction(function () use ($cita, $nuevoCupoId) {
            $cita = Cita::with('cupo.profesional')->lockForUpdate()->findOrFail($cita->id);

            if (!in_array($cita->estado, ['programada', 'confirmada'], true)) {
                abort(422, 'La cita no se puede reprogramar');
            }

            $anterior = $cita->cupo;
            if ($anterior->id === $nuevoCupoId) {
                abort(422, 'El nuevo cupo es el mismo de la cita actual');
            }

            $nuevo = Cupo::with('profesional')->lockForUpdate()->findOrFail($nuevoCupoId);

            if ($nuevo->estado !== 'libre') {
                abort(409, 'El cupo ya no está disponible');
            }
            if ($nuevo->profesional->especialidad_id !== $anterior->profesional->especialidad_id) {
                abort(422, 'La reprogramación debe ser en el mismo servicio');
            }
            if (Carbon::parse($nuevo->fecha . ' ' . $nuevo->hora)->isPast()) {
                abort(422, 'El nuevo horario ya pasó');
            }

            $duplicada = Cita::where('paciente_id', $cita->paciente_id)
                ->where('id', '!=', $cita->id)
                ->whereIn('estado', ['programada', 'confirmada'])
                ->whereHas('cupo', fn ($q) => $q->where('fecha', $nuevo->fecha)
                    ->whereHas('profesional', fn ($p) => $p->where('especialidad_id', $nuevo->profesional->especialidad_id)))
                ->exists();
            if ($duplicada) {
                abort(409, 'El paciente ya tiene una cita en ese servicio ese día');
            }

            $cita->update(['cupo_id' => $nuevo->id, 'estado' => 'programada']);
            $anterior->update(['estado' => 'libre']);
            $nuevo->update(['estado' => 'ocupado']);
            CitaEstado::create([
                'cita_id' => $cita->id,
                'estado'  => 'reprogramada',
                'detalle' => "cupo {$anterior->id} → {$nuevo->id}",
            ]);

            return $cita->load('cupo.profesional.especialidad');
        });
    }

    public function cancelar(Cita $cita): void
    {
        DB::transaction(function () use ($cita) {
            $cita->update(['estado' => 'cancelada']);
            $cita->cupo->update(['estado' => 'libre']);
            CitaEstado::create(['cita_id' => $cita->id, 'estado' => 'cancelada']);
        });
    }

    public function cambiarEstado(Cita $cita, string $estado): void
    {
        DB::transaction(function () use ($cita, $estado) {
            $cita->update(['estado' => $estado]);
            CitaEstado::create(['cita_id' => $cita->id, 'estado' => $estado]);
        });
    }
        /** Próximos cupos libres de un servicio (futuros), opcionalmente desde una fecha. */

}