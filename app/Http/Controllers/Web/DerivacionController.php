<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Derivacion;
use Illuminate\Http\Request;

/** RF-15: el personal atiende las solicitudes que el asistente derivó; el tiempo queda registrado. */
class DerivacionController extends Controller
{
    public function index()
    {
        return view('derivaciones', [
            'pendientes' => Derivacion::whereNull('fin_atencion_at')->orderBy('solicitada_at')->limit(50)->get(),
            'recientes'  => Derivacion::with('atendidaPor')->whereNotNull('fin_atencion_at')->latest('fin_atencion_at')->limit(20)->get(),
        ]);
    }

    public function iniciar(Request $request, int $id)
    {
        $d = Derivacion::findOrFail($id);

        if (!$d->inicio_atencion_at) {
            $d->update(['inicio_atencion_at' => now(), 'atendida_por' => $request->user()->id]);
        }

        return back()->with('ok', 'Atención iniciada');
    }

    public function finalizar(Request $request, int $id)
    {
        $d = Derivacion::findOrFail($id);

        $d->update([
            'inicio_atencion_at' => $d->inicio_atencion_at ?? now(),
            'fin_atencion_at' => now(),
            'atendida_por' => $d->atendida_por ?? $request->user()->id,
        ]);

        return back()->with('ok', 'Derivación atendida');
    }
}
