<?php

namespace App\Services;

use App\Models\{Cita, Cupo, Derivacion, Especialidad, Mensaje, Paciente};
use Carbon\Carbon;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AsistenteService
{
    private const CLAVES = ['intencion', 'paso', 'dni', 'codigo', 'especialidad_id', 'fecha',
        'cita_id', 'cupo_id', 'opciones', 'inicio', 'fallos', 'nombre'];
    private const TRAMITES = ['solicitar', 'cancelar', 'reprogramar', 'consultar'];

    /** Datos de la conversación en curso, para la bitácora (RM-02) y las derivaciones (RF-15). */
    private ?string $intencionDetectada = null;
    private ?string $motivoDerivacion = null;
    private bool $usoIA = false;

    public function __construct(private IntentService $nlu, private CitaService $citas, private GeminiService $gemini) {}

    /**
     * Procesa un mensaje y registra la conversación (RM-02) y las derivaciones al personal (RF-15).
     *
     * @return array{respuesta:string, opciones:array, estado:array}
     * $origen: 'texto' (escrito) | 'boton' (opción elegida) | 'auto' (saludo automático al abrir el chat)
     */
    public function procesar(array $estado, string $mensaje, string $origen = 'texto',
                             ?int $userId = null, ?Paciente $logueado = null): array
    {
        $recibido = now();
        $inicio   = microtime(true);
        $conv = (isset($estado['conversacion']) && preg_match('/^[a-f0-9]{16}$/', (string) $estado['conversacion']))
            ? $estado['conversacion'] : bin2hex(random_bytes(8));
        $pasoPrevio = isset($estado['paso']) && is_string($estado['paso']) ? mb_substr($estado['paso'], 0, 20) : null;

        $this->intencionDetectada = null;
        $this->motivoDerivacion   = null;
        $this->usoIA              = false;

        $res = $this->responder($estado, $mensaje, $userId, $logueado);
        $res['estado']['conversacion'] = $conv;

        $ms = (int) round((microtime(true) - $inicio) * 1000);
        $this->registrarConversacion($conv, $origen, $pasoPrevio, $mensaje, $res['estado']['intencion'] ?? null, $recibido, $ms);

        return $res;
    }

    private function responder(array $estado, string $mensaje, ?int $userId, ?Paciente $logueado): array
    {
        $estado = $this->sanear($estado);
        if ($logueado) {
            $estado['dni'] = $logueado->dni;
        }

        $cls   = $this->nlu->clasificar($mensaje);
        $e     = $this->nlu->entidades($mensaje);
        $aviso = '';
        $this->intencionDetectada = $cls['intencion'];

        // RF-14: no se emiten diagnósticos ni indicaciones clínicas
        if ($cls['clinico']) {
            $sigue = in_array($cls['intencion'], ['solicitar', 'cancelar', 'reprogramar'], true)
                || (!empty($estado['intencion']) && $e['especialidad_id']);
            if (!$sigue) {
                return $this->resp(config('asistente.mensajes.clinico'), $this->menu(), $estado);
            }
            $aviso = config('asistente.mensajes.aviso_clinico') . ' ';
        }

        $enCurso   = $estado['intencion'] ?? null;
        $nueva     = $cls['intencion'];
        $esTramite = in_array($nueva, self::TRAMITES, true);

        if ($esTramite && $nueva !== $enCurso && ($enCurso === null || $cls['score'] >= 4)) {
            $estado  = $this->iniciar($estado, $nueva);
            $enCurso = $nueva;
        }

        // Si las reglas no entienden (o es una pregunta informativa), Gemini interpreta el mensaje.
        // Recibe el texto ya anonimizado y SOLO clasifica o redacta una respuesta informativa.
        if (!$esTramite && $enCurso === null && in_array($nueva, ['desconocida', 'informacion'], true)) {
            $ia = $this->gemini->interpretar($this->anonimizar($mensaje, null));
            if ($ia) {
                $this->usoIA = true;
                $this->intencionDetectada = $ia['intencion'];

                if (in_array($ia['intencion'], self::TRAMITES, true)) {
                    $estado = $this->iniciar($estado, $ia['intencion']);
                    return $this->continuar($estado, $mensaje, $e, $aviso, $userId, $logueado);
                }
                if ($ia['intencion'] === 'humano') {
                    $this->motivoDerivacion = 'humano';
                    return $this->resp(config('asistente.mensajes.humano'), $this->menu(), $estado);
                }
                // RF-14: si la respuesta redactada contiene algo clínico, se descarta
                if ($ia['respuesta'] && !$this->nlu->clasificar($ia['respuesta'])['clinico']) {
                    return $this->resp($aviso . $ia['respuesta'], $this->menu(), $estado);
                }
                if ($ia['intencion'] === 'saludo') {
                    return $this->resp(config('asistente.mensajes.saludo'), $this->menu(), $estado);
                }
                if ($ia['intencion'] === 'despedida') {
                    return $this->resp(config('asistente.mensajes.despedida'), [], $estado);
                }
            }
        }

        if (!$esTramite) {
            $directa = match ($nueva) {
                'saludo'      => [config('asistente.mensajes.saludo'), $this->menu()],
                'despedida'   => [config('asistente.mensajes.despedida'), []],
                'informacion' => [$aviso . config('asistente.mensajes.informacion'), $this->menu()],
                'humano'      => [config('asistente.mensajes.humano'), $this->menu()],
                default       => null,
            };
            if ($directa) {
                if ($nueva === 'humano') { $this->motivoDerivacion = 'humano'; }
                return $this->resp($directa[0], $directa[1], $estado);
            }
            if ($enCurso === null) {
                $estado['fallos'] = ($estado['fallos'] ?? 0) + 1;
                $clave = $estado['fallos'] >= 2 ? 'no_entiendo_2' : 'no_entiendo';
                if ($estado['fallos'] === 2) { $this->motivoDerivacion = 'no_entiendo'; }
                return $this->resp(config("asistente.mensajes.$clave"), $this->menu(), $estado);
            }
        }

        return $this->continuar($estado, $mensaje, $e, $aviso, $userId, $logueado);
    }

    // ---------------------------------------------------------------- flujos

    private function continuar(array $estado, string $mensaje, array $e, string $aviso, ?int $userId, ?Paciente $logueado): array
    {
        if (!$logueado && $e['dni']) { $estado['dni'] = $e['dni']; }
        if ($e['codigo'])            { $estado['codigo'] = $e['codigo']; }
        if ($e['fecha'])             { $estado['fecha'] = $e['fecha']->format('Y-m-d'); }
        if ($e['especialidad_id'] && $estado['intencion'] === 'solicitar') {
            $estado['especialidad_id'] = $e['especialidad_id'];
        }

        return match ($estado['intencion']) {
            'solicitar'   => $this->flujoSolicitar($estado, $mensaje, $e, $aviso, $userId),
            'cancelar',
            'reprogramar' => $this->flujoCita($estado, $mensaje, $e, $aviso, $userId),
            'consultar'   => $this->flujoConsultar($estado, $aviso, $logueado),
        };
    }

    private function flujoSolicitar(array $estado, string $mensaje, array $e, string $aviso, ?int $userId): array
    {
        // 1. Identificación
        if (empty($estado['dni'])) {
            $estado['paso'] = 'dni';
            return $this->resp($aviso . 'Para solicitar su cita, indíqueme su DNI (8 dígitos).', [], $estado);
        }
        $paciente = Paciente::where('dni', $estado['dni'])->first();
        if (!$paciente && empty($estado['nombre'])) {
            $nombre = $this->nombre($mensaje, $estado['paso'] ?? null);
            if (!$nombre) {
                $estado['paso'] = 'nombre';
                return $this->resp('No tengo registrado ese DNI. ¿Cuál es su nombre completo?', [], $estado);
            }
            $estado['nombre'] = $nombre;
        }

        // RF-22: no se guarda ningún dato personal sin consentimiento previo (Ley N.° 29733)
        if (!$paciente || !$paciente->tieneConsentimiento()) {
            if (($estado['paso'] ?? null) !== 'consentimiento') {
                $estado['paso'] = 'consentimiento';
                return $this->resp($this->textoConsentimiento(), ['Sí, acepto', 'No acepto'], $estado);
            }
            if ($this->negativo($mensaje)) {
                return $this->terminar(array_diff_key($estado, ['nombre' => 1]), config('asistente.mensajes.consentimiento_rechazado'));
            }
            if (!$this->afirmativo($mensaje)) {
                return $this->resp('Responda sí o no, por favor. ' . $this->textoConsentimiento(), ['Sí, acepto', 'No acepto'], $estado);
            }
            $paciente ??= Paciente::create(['dni' => $estado['dni'], 'nombres' => $estado['nombre']]);
            $paciente->registrarConsentimiento('web');
        }

        // 2. Servicio
        if (empty($estado['especialidad_id'])) {
            $op = (($estado['paso'] ?? null) === 'servicio') ? $this->elegirOpcion($mensaje, $estado['opciones'] ?? []) : null;
            if ($op) {
                $estado['especialidad_id'] = $op['id'];
            } else {
                $estado['paso'] = 'servicio';
                $estado['opciones'] = Especialidad::orderBy('nombre')->get()
                    ->map(fn ($x) => ['id' => $x->id, 'texto' => $x->nombre])->all();
                return $this->resp($aviso . '¿Para qué servicio necesita la cita?', array_column($estado['opciones'], 'texto'), $estado);
            }
        }

        // 3. Horario
        if (empty($estado['cupo_id'])) {
            $op = (($estado['paso'] ?? null) === 'cupo' && !$e['fecha'])
                ? $this->elegirOpcion($mensaje, $estado['opciones'] ?? []) : null;
            if ($op) {
                $estado['cupo_id'] = $op['id'];
            } else {
                return $this->mostrarCupos($estado, $aviso);
            }
        }
        $cupo = Cupo::with('profesional.especialidad')->find($estado['cupo_id']);
        if (!$cupo || $cupo->estado !== 'libre') {
            $estado['cupo_id'] = null;
            return $this->mostrarCupos($estado, 'Ese horario ya no está disponible. ');
        }

        // 4. Confirmación
        $detalle = $cupo->profesional->especialidad->nombre . ' con ' . $cupo->profesional->nombres . ', ' . $this->etiqueta($cupo);
        if (($estado['paso'] ?? null) !== 'confirmar') {
            $estado['paso'] = 'confirmar';
            return $this->resp("Resumen: $detalle, a nombre de {$paciente->nombres}. ¿Confirma la cita?", ['Sí', 'No'], $estado);
        }
        if ($this->negativo($mensaje)) {
            return $this->terminar($estado, 'De acuerdo, no se registró la cita.');
        }
        if (!$this->afirmativo($mensaje)) {
            return $this->resp('Responda sí o no, por favor. ¿Confirma la cita?', ['Sí', 'No'], $estado);
        }

        try {
            $cita = $this->citas->reservar($paciente, $cupo->id, $userId, 'web', $this->inicio($estado));
        } catch (HttpException $ex) {
            if (str_contains($ex->getMessage(), 'cupo')) {
                $estado['cupo_id'] = null;
                return $this->mostrarCupos($estado, 'Ese horario acaba de ocuparse. ');
            }
            return $this->terminar($estado, $ex->getMessage() . '.');
        }

        return $this->terminar($estado, "Listo, su cita quedó registrada. Su código es {$cita->codigo}: $detalle. Guárdelo para consultar, cancelar o reprogramar.");
    }

    private function flujoCita(array $estado, string $mensaje, array $e, string $aviso, ?int $userId): array
    {
        $accion = $estado['intencion'];

        if (empty($estado['dni'])) {
            $estado['paso'] = 'dni';
            return $this->resp($aviso . "Para $accion su cita, indíqueme su DNI (8 dígitos).", [], $estado);
        }
        if (empty($estado['cita_id'])) {
            if (empty($estado['codigo'])) {
                $estado['paso'] = 'codigo';
                return $this->resp($aviso . 'Indíqueme el código de su cita (por ejemplo, CIT-ABC12345).', [], $estado);
            }
            $encontrada = Cita::where('codigo', $estado['codigo'])
                ->whereHas('paciente', fn ($q) => $q->where('dni', $estado['dni']))->first();
            if (!$encontrada) {
                return $this->terminar($estado, 'No encuentro una cita con ese código y ese DNI. Revise los datos o consulte en el módulo de admisión.');
            }
            $estado['cita_id'] = $encontrada->id;
        }

        $cita = Cita::with(['cupo.profesional.especialidad', 'paciente'])->find($estado['cita_id']);
        if (!$cita || $cita->paciente->dni !== $estado['dni']) {
            return $this->terminar($estado, 'No puedo gestionar esa cita. Consulte en el módulo de admisión.');
        }
        if (!in_array($cita->estado, ['programada', 'confirmada'], true)) {
            return $this->terminar($estado, "La cita {$cita->codigo} está {$cita->estado} y no se puede $accion.");
        }
        $desc = $this->descripcion($cita);

        // ---- Cancelar
        if ($accion === 'cancelar') {
            if (($estado['paso'] ?? null) !== 'confirmar') {
                $estado['paso'] = 'confirmar';
                return $this->resp("Voy a cancelar la cita {$cita->codigo}: $desc. ¿Confirma?", ['Sí', 'No'], $estado);
            }
            if ($this->negativo($mensaje)) {
                return $this->terminar($estado, 'De acuerdo, la cita sigue vigente.');
            }
            if (!$this->afirmativo($mensaje)) {
                return $this->resp('Responda sí o no, por favor.', ['Sí', 'No'], $estado);
            }
            $this->citas->cancelar($cita, $this->inicio($estado), 'web', $userId);
            return $this->terminar($estado, "La cita {$cita->codigo} fue cancelada y el horario quedó liberado.");
        }

        // ---- Reprogramar (RF-12)
        $estado['especialidad_id'] = $cita->cupo->profesional->especialidad_id;
        if (empty($estado['cupo_id'])) {
            $op = (($estado['paso'] ?? null) === 'cupo' && !$e['fecha'])
                ? $this->elegirOpcion($mensaje, $estado['opciones'] ?? []) : null;
            if ($op) {
                $estado['cupo_id'] = $op['id'];
            } else {
                return $this->mostrarCupos($estado, "Su cita actual es: $desc. ", $cita->cupo_id);
            }
        }
        $nuevo = Cupo::with('profesional')->find($estado['cupo_id']);
        if (!$nuevo || $nuevo->estado !== 'libre') {
            $estado['cupo_id'] = null;
            return $this->mostrarCupos($estado, 'Ese horario ya no está disponible. ', $cita->cupo_id);
        }
        if (($estado['paso'] ?? null) !== 'confirmar') {
            $estado['paso'] = 'confirmar';
            return $this->resp("Cambiaré la cita {$cita->codigo} a: {$this->etiqueta($nuevo)} con {$nuevo->profesional->nombres}. ¿Confirma?", ['Sí', 'No'], $estado);
        }
        if ($this->negativo($mensaje)) {
            return $this->terminar($estado, 'De acuerdo, la cita no se modificó.');
        }
        if (!$this->afirmativo($mensaje)) {
            return $this->resp('Responda sí o no, por favor.', ['Sí', 'No'], $estado);
        }
        try {
            $this->citas->reprogramar($cita, $nuevo->id, $userId, $this->inicio($estado), 'web');
        } catch (HttpException $ex) {
            return $this->terminar($estado, $ex->getMessage() . '.');
        }
        return $this->terminar($estado, "Listo, la cita {$cita->codigo} fue reprogramada para el {$this->etiqueta($nuevo)} con {$nuevo->profesional->nombres}.");
    }

    private function flujoConsultar(array $estado, string $aviso, ?Paciente $logueado): array
    {
        // Con sesión (app): lista sus citas vigentes. Sin sesión: exige DNI + código (no se listan citas solo con DNI).
        if ($logueado) {
            $citas = Cita::with('cupo.profesional.especialidad')
                ->where('paciente_id', $logueado->id)->whereIn('estado', ['programada', 'confirmada'])->get()
                ->sortBy(fn ($c) => $c->cupo->fecha . $c->cupo->hora)->take(5);
            if ($citas->isEmpty()) {
                return $this->terminar($estado, 'No tiene citas vigentes.');
            }
            return $this->terminar($estado, "Sus citas vigentes:\n" . $citas->map(fn ($c) => "• {$c->codigo}: " . $this->descripcion($c))->implode("\n"));
        }
        if (empty($estado['dni'])) {
            $estado['paso'] = 'dni';
            return $this->resp($aviso . 'Para consultar su cita, indíqueme su DNI (8 dígitos).', [], $estado);
        }
        if (empty($estado['codigo'])) {
            $estado['paso'] = 'codigo';
            return $this->resp('Indíqueme el código de su cita (por ejemplo, CIT-ABC12345).', [], $estado);
        }
        $cita = Cita::with('cupo.profesional.especialidad')->where('codigo', $estado['codigo'])
            ->whereHas('paciente', fn ($q) => $q->where('dni', $estado['dni']))->first();
        if (!$cita) {
            return $this->terminar($estado, 'No encuentro una cita con ese código y ese DNI.');
        }
        return $this->terminar($estado, "La cita {$cita->codigo} está {$cita->estado}: " . $this->descripcion($cita));
    }

    private function textoConsentimiento(): string
    {
        return config('asistente.mensajes.consentimiento')
            . ($this->gemini->activo() ? ' ' . config('asistente.mensajes.aviso_ia') : '');
    }

    // ------------------------------------------------------ bitácora (RM-02)

    /** Guarda el mensaje (sin datos de identificación) y, si corresponde, la derivación al personal. */
    private function registrarConversacion(string $conv, string $origen, ?string $pasoPrevio, string $mensaje,
                                           ?string $intencionActiva, Carbon $recibido, int $ms): void
    {
        try {
            $periodo = config('medicion.periodo');
            $fin = now();

            Mensaje::create([
                'conversacion' => $conv,
                'origen' => in_array($origen, ['texto', 'boton', 'auto'], true) ? $origen : 'texto',
                'paso_previo' => $pasoPrevio,
                'mensaje' => $this->anonimizar($mensaje, $pasoPrevio),
                'intencion_identificada' => $this->intencionDetectada,
                'intencion_activa' => $intencionActiva,
                'recibido_at' => $recibido,
                'respondido_at' => $fin,
                'respuesta_ms' => $ms,
                'periodo' => $periodo,
                'asistido_ia' => $this->usoIA,
            ]);

            if ($this->motivoDerivacion) {
                Derivacion::create([
                    'conversacion' => $conv,
                    'motivo' => $this->motivoDerivacion,
                    'solicitada_at' => $recibido,
                    'periodo' => $periodo,
                ]);
            }
        } catch (\Throwable $e) {
            report($e); // la bitácora nunca debe romper la conversación
        }
    }

    /** Quita DNI, códigos de cita, correos, teléfonos y nombres antes de guardar el mensaje. */
    private function anonimizar(string $mensaje, ?string $pasoPrevio): string
    {
        if ($pasoPrevio === 'nombre') {
            return '[NOMBRE]';
        }
        $m = preg_replace('/CIT-[A-Z0-9]{8}/i', '[CODIGO]', $mensaje);
        $m = preg_replace('/[\w.+-]+@[\w-]+\.[\w.-]+/u', '[CORREO]', $m);
        $m = preg_replace('/\b\d{9,}\b/', '[TELEFONO]', $m);
        $m = preg_replace('/\b\d{8}\b/', '[DNI]', $m);

        return mb_substr($m, 0, 500);
    }

    // -------------------------------------------------------------- ayudas

    private function mostrarCupos(array $estado, string $prefijo, ?int $excluir = null): array
    {
        $cupos = $this->citas->cuposLibres((int) $estado['especialidad_id'], $estado['fecha'] ?? null, 5, $excluir);
        if ($cupos->isEmpty()) {
            return $this->terminar($estado, $prefijo . config('asistente.mensajes.sin_cupos'));
        }
        $estado['paso'] = 'cupo';
        $estado['opciones'] = $cupos->values()->map(fn ($c, $i) => [
            'id' => $c->id,
            'texto' => ($i + 1) . ') ' . $this->etiqueta($c) . ' · ' . $c->profesional->nombres,
        ])->all();

        return $this->resp($prefijo . 'Estos son los próximos horarios disponibles. Elija uno (por ejemplo, "2") o indique otra fecha:',
            array_column($estado['opciones'], 'texto'), $estado);
    }

    private function elegirOpcion(string $mensaje, array $opciones): ?array
    {
        if (!$opciones) { return null; }
        $t = $this->nlu->normalizar($mensaje);

        if (preg_match('/^(\d{1,2})\b/', $t, $m) && isset($opciones[(int) $m[1] - 1])) {
            return $opciones[(int) $m[1] - 1];
        }
        $ord = ['primero' => 1, 'primera' => 1, 'segundo' => 2, 'segunda' => 2, 'tercero' => 3, 'tercera' => 3,
                'cuarto' => 4, 'cuarta' => 4, 'quinto' => 5, 'quinta' => 5];
        foreach ($ord as $w => $n) {
            if (preg_match('/\b' . $w . '\b/', $t) && isset($opciones[$n - 1])) { return $opciones[$n - 1]; }
        }
        foreach ($opciones as $o) {
            if ($t !== '' && $t === $this->nlu->normalizar($o['texto'])) { return $o; }
        }
        return null;
    }

    private function iniciar(array $estado, string $intencion): array
    {
        return array_filter([
            'intencion' => $intencion,
            'dni'       => $estado['dni'] ?? null,
            'inicio'    => now()->toIso8601String(), // inicio del trámite (RM-01)
            'fallos'    => 0,
        ], fn ($v) => $v !== null);
    }

    private function terminar(array $estado, string $texto): array
    {
        $nuevo = array_filter(['dni' => $estado['dni'] ?? null, 'fallos' => 0], fn ($v) => $v !== null);
        return $this->resp($texto, $this->menu(), $nuevo);
    }

    private function resp(string $texto, array $opciones, array $estado): array
    {
        return ['respuesta' => $texto, 'opciones' => array_values($opciones), 'estado' => $estado];
    }

    private function menu(): array { return config('asistente.menu'); }

    private function sanear(array $estado): array
    {
        $e = array_intersect_key($estado, array_flip(self::CLAVES));
        if (isset($e['dni']) && !preg_match('/^\d{8}$/', (string) $e['dni'])) { unset($e['dni']); }
        if (isset($e['codigo']) && !preg_match('/^CIT-[A-Z0-9]{8}$/', (string) $e['codigo'])) { unset($e['codigo']); }
        if (isset($e['opciones'])) {
            $e['opciones'] = is_array($e['opciones'])
                ? array_slice(array_values(array_filter($e['opciones'], fn ($o) => is_array($o) && isset($o['id'], $o['texto']))), 0, 10)
                : [];
        }
        return $e;
    }

    private function inicio(array $estado): Carbon
    {
        return (!empty($estado['inicio']) && strtotime((string) $estado['inicio'])) ? Carbon::parse($estado['inicio']) : now();
    }

    private function nombre(string $mensaje, ?string $paso): ?string
    {
        $m = trim($mensaje);
        if ($paso !== 'nombre' || !preg_match('/^[\p{L}][\p{L} .\'-]{4,79}$/u', $m)) { return null; }
        return mb_convert_case($m, MB_CASE_TITLE, 'UTF-8');
    }

    private function etiqueta(Cupo $c): string
    {
        return Carbon::parse($c->fecha)->locale('es')->isoFormat('ddd D/M') . ' ' . substr($c->hora, 0, 5);
    }

    private function descripcion(Cita $cita): string
    {
        $c = $cita->cupo;
        return $c->profesional->especialidad->nombre . ' con ' . $c->profesional->nombres . ', ' . $this->etiqueta($c);
    }

    private function afirmativo(string $m): bool
    {
        return (bool) preg_match('/^(si|sii|ok|dale|claro|confirmo|confirmar|correcto|de acuerdo|afirmativo)\b/', $this->nlu->normalizar($m));
    }

    private function negativo(string $m): bool
    {
        return (bool) preg_match('/^(no|nop|nada|negativo|mejor no)\b/', $this->nlu->normalizar($m));
    }
}