<?php

namespace App\Http\Middleware;

use App\Models\Bitacora;
use Closure;
use Illuminate\Http\Request;

class RegistrarBitacora
{
    public function handle(Request $request, Closure $next)
    {
        $inicio = microtime(true);
        $response = $next($request);
        $ms = (int) round((microtime(true) - $inicio) * 1000);

        try {
            Bitacora::create([
                'user_id' => $request->user()?->id ?? $request->user('sanctum')?->id,
                'operacion' => $request->method() . ' /' . $request->path(),
                'resultado' => $response->getStatusCode() < 400 ? 'exitoso' : 'error',
                'codigo_http' => $response->getStatusCode(),
                'tiempo_ms' => $ms,
                'periodo' => config('medicion.periodo'),
            ]);
        } catch (\Throwable $e) {
            // la bitácora nunca debe romper la respuesta de la API
        }

        return $response;
    }
}