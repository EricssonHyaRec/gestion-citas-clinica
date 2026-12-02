<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Services\CitaService;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $paciente = $request->user()->paciente;
        return Cita::with('cupo.profesional.especialidad')
            ->where('paciente_id', $paciente?->id)
            ->latest()->get();
    }

    public function store(Request $request, CitaService $servicio)
    {
        $request->validate([
            'cupo_id' => 'required|exists:cupos,id',
            'inicio_registro' => 'nullable|date',
        ]);

        $paciente = $request->user()->paciente;
        if (!$paciente) {
            return response()->json(['mensaje' => 'El usuario no tiene paciente asociado'], 422);
        }

        $inicio = $request->filled('inicio_registro')
            ? \Carbon\Carbon::parse($request->inicio_registro)
            : now();

        $cita = $servicio->reservar($paciente, (int) $request->cupo_id, $request->user()->id, 'web', $inicio);

        return response()->json($cita->load('cupo.profesional.especialidad'), 201);
    }

    public function cancelar(Request $request, $id, CitaService $servicio)
    {
        $paciente = $request->user()->paciente;
        $cita = Cita::where('paciente_id', $paciente?->id)->findOrFail($id);

        if (!in_array($cita->estado, ['programada', 'confirmada'])) {
            return response()->json(['mensaje' => 'La cita no se puede cancelar'], 422);
        }

        $servicio->cancelar($cita, now(), 'web', $request->user()->id);

        return response()->json(['mensaje' => 'Cita cancelada y cupo liberado']);
    }
    public function reprogramar(Request $request, $id, CitaService $servicio)
    {
        $request->validate(['cupo_id' => 'required|exists:cupos,id']);

        $paciente = $request->user()->paciente;
        $cita = Cita::where('paciente_id', $paciente?->id)->findOrFail($id);

        return response()->json($servicio->reprogramar($cita, (int) $request->cupo_id, $request->user()->id, now(), 'web'));
    }
}