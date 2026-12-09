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
            'canal' => 'required|in:presencial,telefonico',
            'consentimiento' => 'nullable|boolean',
        ]);

        $paciente = Paciente::firstOrCreate(
            ['dni' => $d['dni']],
            ['nombres' => $d['nombres'], 'telefono' => $d['telefono'] ?? null]
        );

        // RF-22: sin consentimiento registrado no se registra la cita
        if (!$paciente->tieneConsentimiento()) {
            if (!$request->boolean('consentimiento')) {
                if ($paciente->wasRecentlyCreated) {
                    $paciente->delete();
                }
                return back()->withErrors(['cita' => 'El paciente debe aceptar el tratamiento de sus datos personales (Ley N.° 29733).'])->withInput();
            }
            $paciente->registrarConsentimiento($d['canal']);
        }

        try {
            $cita = $servicio->reservar(
                $paciente,
                (int) $d['cupo_id'],
                $request->user()->id,
                $d['canal'],
                isset($d['inicio_registro']) ? Carbon::parse($d['inicio_registro']) : now()
            );
        } catch (HttpException $e) {
            return back()->withErrors(['cita' => $e->getMessage()])->withInput();
        }

        return back()->with('ok', 'Cita registrada: ' . $cita->codigo);
    }

    public function estado(Request $request, $id, CitaService $servicio)
    {
        $request->validate(['estado' => 'required|in:confirmada,cancelada']);

        $cita = Cita::findOrFail($id);

        if (!in_array($cita->estado, ['programada', 'confirmada'], true)) {
            return back()->withErrors(['cita' => 'La cita ya está cerrada']);
        }

        if ($request->estado === 'cancelada') {
            $servicio->cancelar($cita, now(), 'presencial', $request->user()->id);
        } else {
            $servicio->cambiarEstado($cita, 'confirmada');
        }

        return back()->with('ok', 'Cita actualizada');
    }
}