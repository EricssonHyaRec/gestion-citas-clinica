<?php

namespace App\Http\Middleware;

use App\Models\Bitacora;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Registra cada llamada (RM-04). El tiempo se mide al terminar de armar la respuesta y
 * la fila se guarda en terminate(), es decir, DESPUÉS de enviar la respuesta al cliente:
 * así el registro no suma latencia a la llamada que está midiendo.
 */
class RegistrarBitacora
{
    public function handle(Request $request, Closure $next)
    {
        $inicio = microtime(true);
        $response = $next($request);
        $request->attributes->set('bitacora_ms', (int) round((microtime(true) - $inicio) * 1000));

        return $response;
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            Bitacora::create([
                'user_id' => $request->user()?->id ?? $request->user('sanctum')?->id,
                'operacion' => $request->method() . ' /' . $request->path(),
                'resultado' => $response->getStatusCode() < 400 ? 'exitoso' : 'error',
                'codigo_http' => $response->getStatusCode(),
                'tiempo_ms' => (int) $request->attributes->get('bitacora_ms', 0),
                'periodo' => config('medicion.periodo'),
            ]);
        } catch (\Throwable $e) {
            // la bitácora nunca debe romper la respuesta
        }
    }
}
