<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\{Cupo, Profesional};
use Carbon\Carbon;
use Illuminate\Http\Request;

class CupoController extends Controller
{
    public function index()
    {
        return view('cupos', [
            'profesionales' => Profesional::with('especialidad')->get(),
            'cupos' => Cupo::with('profesional.especialidad')
                ->where('fecha', '>=', now()->toDateString())
                ->orderBy('fecha')->orderBy('hora')->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'profesional_id' => 'required|exists:profesionales,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'intervalo' => 'required|in:15,20,30,60',
        ]);

        $h = Carbon::createFromFormat('H:i', $d['hora_inicio']);
        $fin = Carbon::createFromFormat('H:i', $d['hora_fin']);
        $creados = 0;

        while ($h->lt($fin)) {
            $cupo = Cupo::firstOrCreate([
                'profesional_id' => $d['profesional_id'],
                'fecha' => $d['fecha'],
                'hora' => $h->format('H:i'),
            ]);
            if ($cupo->wasRecentlyCreated) {
                $creados++;
            }
            $h->addMinutes((int) $d['intervalo']);
        }

        return back()->with('ok', "$creados cupos creados");
    }

    public function destroy($id)
    {
        $cupo = Cupo::findOrFail($id);

        if ($cupo->estado !== 'libre') {
            return back()->withErrors(['cupo' => 'No se puede eliminar un cupo ocupado']);
        }

        $cupo->delete();
        return back()->with('ok', 'Cupo eliminado');
    }
}