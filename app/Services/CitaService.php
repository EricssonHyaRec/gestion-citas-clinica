<?php

namespace App\Services;

use App\Models\{Cita, CitaEstado, Cupo, Paciente};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CitaService
{
    public function reservar(Paciente $paciente, int $cupoId, ?int $userId, string $canal, $inicio = null): Cita
    {
        $inicio = $inicio ?? now();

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
}