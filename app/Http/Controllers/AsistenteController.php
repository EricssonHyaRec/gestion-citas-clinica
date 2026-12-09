<?php

namespace App\Http\Controllers;

use App\Services\AsistenteService;
use Illuminate\Http\Request;

class AsistenteController extends Controller
{
    public function responder(Request $r, AsistenteService $asistente)
    {
        $d = $r->validate([
            'mensaje'   => 'required|string|max:500',
            'origen'    => 'nullable|in:texto,boton,auto',
            'estado'    => 'nullable|array',
            'reiniciar' => 'nullable|boolean',
        ]);

        $esApi  = $r->is('api/*');
        $estado = $r->boolean('reiniciar') ? [] : ($esApi ? ($d['estado'] ?? []) : $r->session()->get('asistente', []));

        $user = $r->user();   // null en la web pública; usuario con token en la API
        $res  = $asistente->procesar($estado, $d['mensaje'], $d['origen'] ?? 'texto', $user?->id, $user?->paciente);

        if (!$esApi) {
            $r->session()->put('asistente', $res['estado']);
        }
        return response()->json($res);
    }
}