<?php
//////////////////////////Normaliza el texto, clasifica la intención y extrae DNI, código, fecha y servicio.
namespace App\Services;

use App\Models\Especialidad;
use DateTimeImmutable;

class IntentService
{
    public function normalizar(string $texto): string
    {
        $t = mb_strtolower($texto, 'UTF-8');
        $t = strtr($t, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
        $t = preg_replace('/[^a-z0-9\/\- ]/', ' ', $t);
        return trim(preg_replace('/\s+/', ' ', $t));
    }

    private function coincide(string $token, string $stem): bool
    {
        return $token === $stem || $token === $stem . 's'
            || (strlen($stem) >= 5 && str_starts_with($token, $stem));
    }

    /** @return array{intencion:string, score:int, clinico:bool} */
    public function clasificar(string $mensaje): array
    {
        $texto  = $this->normalizar($mensaje);
        $tokens = $texto === '' ? [] : explode(' ', $texto);
        $puntajes = [];

        foreach (config('asistente.intenciones') as $intencion => $def) {
            $p = 0;
            foreach ($def['stems'] ?? [] as $stem => $peso) {
                foreach ($tokens as $t) {
                    if ($this->coincide($t, $stem)) { $p += $peso; break; }
                }
            }
            foreach ($def['frases'] ?? [] as $regex) {
                if (preg_match($regex, $texto)) { $p += 3; }
            }
            $puntajes[$intencion] = $p;
        }

        arsort($puntajes);
        $claves  = array_keys($puntajes);
        $top     = $puntajes[$claves[0]];
        $segundo = $puntajes[$claves[1]] ?? 0;
        $intencion = ($top < config('asistente.umbral') || $top === $segundo) ? 'desconocida' : $claves[0];

        $clinico = false;
        foreach ($tokens as $t) {
            foreach (config('asistente.clinico') as $c) {
                if ($this->coincide($t, $c)) { $clinico = true; break 2; }
            }
        }
        foreach (config('asistente.clinico_frases') as $regex) {
            if (preg_match($regex, $texto)) { $clinico = true; }
        }

        return ['intencion' => $intencion, 'score' => $top, 'clinico' => $clinico];
    }

    /** @return array{dni:?string, codigo:?string, fecha:?DateTimeImmutable, especialidad_id:?int} */
    public function entidades(string $mensaje): array
    {
        $e = ['dni' => null, 'codigo' => null, 'fecha' => null, 'especialidad_id' => null];

        if (preg_match('/CIT-?([A-Z0-9]{8})/i', $mensaje, $m)) {
            $e['codigo'] = 'CIT-' . strtoupper($m[1]);
        }
        $sinCodigo = preg_replace('/CIT-?[A-Z0-9]{8}/i', ' ', $mensaje);
        if (preg_match('/(?<!\d)(\d{8})(?!\d)/', $sinCodigo, $m)) {
            $e['dni'] = $m[1];
        }

        $texto = $this->normalizar($mensaje);
        $e['fecha'] = $this->fecha($texto);
        $e['especialidad_id'] = $this->especialidad($texto);

        return $e;
    }

    private function fecha(string $t): ?DateTimeImmutable
    {
        $hoy = new DateTimeImmutable('today');

        if (preg_match('/\bpasado manana\b/', $t)) return $hoy->modify('+2 days');
        if (preg_match('/\bmanana\b/', $t))         return $hoy->modify('+1 day');
        if (preg_match('/\bhoy\b/', $t))            return $hoy;

        $dias = ['lunes' => 'monday', 'martes' => 'tuesday', 'miercoles' => 'wednesday', 'jueves' => 'thursday',
                 'viernes' => 'friday', 'sabado' => 'saturday', 'domingo' => 'sunday'];
        foreach ($dias as $es => $en) {
            if (preg_match('/\b' . $es . '\b/', $t)) return $hoy->modify('next ' . $en);
        }

        if (preg_match('/(?<!\d)(\d{1,2})[\/\-](\d{1,2})(?:[\/\-](\d{2,4}))?(?!\d)/', $t, $m)) {
            $anio = isset($m[3]) ? (strlen($m[3]) === 2 ? 2000 + (int) $m[3] : (int) $m[3]) : (int) $hoy->format('Y');
            if (checkdate((int) $m[2], (int) $m[1], $anio)) {
                $f = $hoy->setDate($anio, (int) $m[2], (int) $m[1]);
                if (!isset($m[3]) && $f < $hoy) { $f = $f->modify('+1 year'); }
                return $f;
            }
        }
        return null;
    }

    private function especialidad(string $t): ?int
    {
        $sinonimos = config('asistente.sinonimos', []);
        $mejor = null;
        $max = 0;

        foreach (Especialidad::all() as $esp) {
            $nombre = $this->normalizar($esp->nombre);
            $claves = array_merge(
                array_filter(explode(' ', $nombre), fn ($w) => strlen($w) >= 5),
                $sinonimos[$nombre] ?? []
            );

            $puntos = 0;
            foreach ($claves as $c) {
                if (preg_match('/\b' . preg_quote($c, '/') . '\b/', $t)) { $puntos++; }
            }
            if ($puntos === 0) { // tolerancia a errores de tipeo
                foreach (explode(' ', $t) as $w) {
                    foreach ($claves as $c) {
                        if (strlen($w) >= 6 && strlen($c) >= 6 && levenshtein($w, $c) <= 2) { $puntos = 1; }
                    }
                }
            }
            if ($puntos > $max) { $max = $puntos; $mejor = $esp->id; }
        }
        return $mejor;
    }
}