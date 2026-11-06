<?php
namespace App\Http\Controllers;

use App\Models\{Especialidad, Cupo, Cita};
use Illuminate\Http\Request;

class AsistenteController extends Controller
{
    private const AVISO = 'El asistente atiende solo trámites administrativos.';

    public function responder(Request $r)
    {
        $accion = $r->input('accion', 'menu');
        $user   = $r->user();

        switch ($accion) {
            case 'solicitar':   // Paso 1: servicio
                return $this->msg('¿Para qué servicio necesita la cita?',
                    Especialidad::all()->map(fn($e) => [
                        'texto' => $e->nombre, 'accion' => 'cupos', 'id' => $e->id]));

            case 'cupos':       // Paso 2: fecha y hora
                $cupos = Cupo::where('especialidad_id', $r->id)
                    ->where('disponible', true)
                    ->where('fecha', '>=', now()->toDateString())
                    ->orderBy('fecha')->orderBy('hora')->limit(6)->get();
                if ($cupos->isEmpty())
                    return $this->msg('No hay cupos disponibles. Puede acudir al módulo de admisión.',
                        [$this->personal()]);
                return $this->msg('Elija fecha y hora:', $cupos->map(fn($c) => [
                    'texto' => "$c->fecha $c->hora", 'accion' => 'confirmar', 'id' => $c->id]));

            case 'confirmar':   // Paso 3: confirmar (evita doble reserva)
                $cita = \DB::transaction(function () use ($r, $user) {
                    $cupo = Cupo::lockForUpdate()->find($r->id);
                    if (!$cupo || !$cupo->disponible) return null;
                    $cupo->update(['disponible' => false]);
                    return Cita::create([
                        'paciente_id' => $user->id, 'cupo_id' => $cupo->id,
                        'estado' => 'confirmada', 'canal' => 'asistente',
                    ]);
                });
                return $cita
                    ? $this->msg("Cita confirmada. Código: {$cita->id}.", [$this->menuBtn()])
                    : $this->msg('Ese horario ya fue tomado. Elija otro.',
                        [['texto' => 'Ver horarios', 'accion' => 'solicitar']]);

            case 'mis_citas':   // cancelar / reprogramar
                $citas = Cita::where('paciente_id', $user->id)
                    ->where('estado', 'confirmada')->latest()->limit(5)->get();
                if ($citas->isEmpty())
                    return $this->msg('No tiene citas activas.', [$this->menuBtn()]);
                return $this->msg('Seleccione la cita a cancelar:', $citas->map(fn($c) => [
                    'texto' => "Cita #{$c->id}", 'accion' => 'cancelar', 'id' => $c->id]));

            case 'cancelar':
                $cita = Cita::where('paciente_id', $user->id)->find($r->id);
                if ($cita) {
                    $cita->update(['estado' => 'cancelada']);
                    Cupo::whereKey($cita->cupo_id)->update(['disponible' => true]);
                }
                return $this->msg('Cita cancelada. Puede solicitar otra cuando quiera.',
                    [$this->menuBtn()]);

            case 'personal':
                return $this->msg('Puede ser atendido en el módulo de admisión. El canal presencial siempre está disponible.',
                    [$this->menuBtn()]);

            default:            // menú; texto libre clínico se deriva
                $txt = mb_strtolower($r->input('mensaje', ''));
                if (preg_match('/dolor|fiebre|medicina|tratamiento|diagn|receta|s[ií]ntoma/', $txt))
                    return $this->msg('No puedo orientar temas de salud. ' . self::AVISO, [$this->personal()]);
                return $this->msg('¿Qué desea hacer? ' . self::AVISO, [
                    ['texto' => 'Solicitar una cita', 'accion' => 'solicitar'],
                    ['texto' => 'Cancelar una cita',  'accion' => 'mis_citas'],
                    $this->personal(),
                ]);
        }
    }

    private function msg($t, $o) { return response()->json(['respuesta' => $t, 'opciones' => collect($o)->values()]); }
    private function personal()  { return ['texto' => 'Hablar con el personal', 'accion' => 'personal']; }
    private function menuBtn()   { return ['texto' => 'Menú', 'accion' => 'menu']; }
}