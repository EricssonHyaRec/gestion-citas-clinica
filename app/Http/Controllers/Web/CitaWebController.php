<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\{Cita, Cupo, Paciente};
use App\Services\CitaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CitaWebController extends Controller
{
    public function index()
    {
        return view('citas', [
            'cupos' => Cupo::with('profesional.especialidad')
                ->where('estado', 'libre')
                ->where('fecha', '>=', now()->toDateString())
                ->orderBy('fecha')->orderBy('hora')->limit(100)->get(),
            'citas' => Cita::with('paciente', 'cupo.profesional.especialidad')
                ->latest()->limit(30)->get(),
            'inicio' => now()->toIso8601String(),
        ]);
    }

    public function store(Request $request, CitaService $servicio)
    {
        $d = $request->validate([
            'dni' => 'required|digits:8',
            'nombres' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:15',
            'cupo_id' => 'required|exists:cupos,id',
            'inicio_registro' => 'nullable|date',
        ]);

        $paciente = Paciente::firstOrCreate(
            ['dni' => $d['dni']],
            ['nombres' => $d['nombres'], 'telefono' => $d['telefono'] ?? null]
        );

        try {
            $cita = $servicio->reservar(
                $paciente,
                (int) $d['cupo_id'],
                $request->user()->id,
                'consola',
                isset($d['inicio_registro']) ? Carbon::parse($d['inicio_registro']) : now()
            );
        } catch (HttpException $e) {
            return back()->withErrors(['cita' => $e->getMessage()])->withInput();
        }

        return back()->with('ok', 'Cita registrada: ' . $cita->codigo);
    }

    public function estado(Request $request, $id, CitaService $servicio)
    {
        $request->validate(['estado' => 'required|in:confirmada,llegada,atendida,ausente,cancelada']);

        $cita = Cita::findOrFail($id);

        if (!in_array($cita->estado, ['programada', 'confirmada'])) {
            return back()->withErrors(['cita' => 'La cita ya está cerrada']);
        }

        $nuevo = $request->estado;

        if ($nuevo === 'llegada') {
            $cita->update(['llegada_at' => now()]);
        } elseif ($nuevo === 'cancelada') {
            $servicio->cancelar($cita);
        } else {
            $servicio->cambiarEstado($cita, $nuevo);
        }

        return back()->with('ok', 'Cita actualizada');
    }
}