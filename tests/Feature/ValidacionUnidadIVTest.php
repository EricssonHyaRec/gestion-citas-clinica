<?php

namespace Tests\Feature;

use App\Models\{Cita, Consentimiento, Cupo, Derivacion, Mensaje, Paciente, User};
use App\Services\{AsistenteService, CitaService};
use Database\Seeders\DatosInicialesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Pruebas adicionales de Unidad IV. Referencia: commit 816f22b. */
class ValidacionUnidadIVTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatosInicialesSeeder::class);
        config(['medicion.periodo' => 'O2']); // Solo etiqueta de datos sintéticos de prueba.
    }

    private function conversar(string ...$mensajes): array
    {
        $estado = [];
        $r = [];
        $a = app(AsistenteService::class);
        foreach ($mensajes as $mensaje) {
            $r = $a->procesar($estado, $mensaje, 'texto');
            $estado = $r['estado'];
        }
        return $r;
    }

    private function consentimiento(string $dni, ?string $respuesta = null): array
    {
        $mensajes = ['quiero sacar una cita de odontología', $dni, 'Persona Ficticia'];
        if ($respuesta !== null) {
            $mensajes[] = $respuesta;
        }
        return $this->conversar(...$mensajes);
    }

    private function personal(string $rol): User
    {
        return User::where('rol', $rol)->firstOrFail();
    }

    private function reservar(): Cita
    {
        $cupo = Cupo::where('estado', 'libre')->firstOrFail();
        $paciente = Paciente::where('dni', '12345678')->firstOrFail();
        return app(CitaService::class)->reservar($paciente, $cupo->id, null, 'web', now()->subSeconds(30));
    }

    private function rutaCsv(string $tipo): string
    {
        return '/reportes/exportar/'.$tipo.'?'.http_build_query([
            'desde' => now()->subDay()->toDateString(),
            'hasta' => now()->addDays(2)->toDateString(),
        ]);
    }

    private function csv(string $tipo): array
    {
        $response = $this->actingAs($this->personal('jefatura'))->get($this->rutaCsv($tipo));
        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', (string) $response->headers->get('Content-Disposition'));
        $contenido = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $contenido);
        $fp = fopen('php://temp', 'w+');
        fwrite($fp, substr($contenido, 3));
        rewind($fp);
        $header = fgetcsv($fp, 0, ',', '"', '\\');
        $rows = [];
        while (($linea = fgetcsv($fp, 0, ',', '"', '\\')) !== false) {
            if ($linea === [null]) { continue; }
            $this->assertCount(count($header), $linea);
            $rows[] = array_combine($header, $linea);
        }
        fclose($fp);
        return [$header, $rows, $contenido];
    }

    public function test_cp01_aceptar_consentimiento_y_reservar(): void
    {
        $dni = '00000001';
        $r = $this->consentimiento($dni);
        $this->assertSame('consentimiento', $r['estado']['paso']);
        $this->assertDatabaseMissing('pacientes', ['dni' => $dni]);
        $a = app(AsistenteService::class);
        $r = $a->procesar($r['estado'], 'Sí, acepto', 'boton');
        $paciente = Paciente::where('dni', $dni)->firstOrFail();
        $this->assertDatabaseHas('consentimientos', ['paciente_id' => $paciente->id, 'canal' => 'web', 'version' => config('asistente.consentimiento_version')]);
        $this->assertNotNull($paciente->consentimientos()->firstOrFail()->aceptado_at);
        $this->assertSame('cupo', $r['estado']['paso']);
        $r = $a->procesar($r['estado'], '1', 'boton');
        $this->assertSame('confirmar', $r['estado']['paso']);
        $r = $a->procesar($r['estado'], 'Sí', 'boton');
        $this->assertStringContainsString('CIT-', $r['respuesta']);
        $this->assertDatabaseHas('citas', ['paciente_id' => $paciente->id, 'canal' => 'web', 'estado' => 'programada']);
    }

    public function test_cp02_rechazar_consentimiento_no_crea_paciente_ni_cita(): void
    {
        $antes = Consentimiento::count();
        $citas = Cita::count();
        $r = $this->consentimiento('00000002', 'No acepto');
        $this->assertStringContainsString('No se registró', $r['respuesta']);
        $this->assertDatabaseMissing('pacientes', ['dni' => '00000002']);
        $this->assertSame($antes, Consentimiento::count());
        $this->assertSame($citas, Cita::count());
    }

    public function test_cp03_respuesta_ambigua_no_acepta_consentimiento(): void
    {
        $antes = Consentimiento::count();
        $r = $this->consentimiento('00000003', 'Tal vez');
        $this->assertSame('consentimiento', $r['estado']['paso']);
        $this->assertStringContainsString('Responda sí o no', $r['respuesta']);
        $this->assertDatabaseMissing('pacientes', ['dni' => '00000003']);
        $this->assertSame($antes, Consentimiento::count());
    }

    public function test_cp04_derivacion_solicitada_por_usuario(): void
    {
        $r = $this->conversar('Quiero hablar con el personal');
        $this->assertDatabaseHas('derivaciones', ['conversacion' => $r['estado']['conversacion'], 'motivo' => 'humano', 'periodo' => 'O2']);
        $d = Derivacion::firstOrFail();
        $this->assertNull($d->inicio_atencion_at);
        $this->assertNull($d->fin_atencion_at);
    }

    public function test_cp05_derivacion_despues_de_dos_mensajes_no_reconocidos(): void
    {
        $a = app(AsistenteService::class);
        $r = $a->procesar([], 'zxqvbnm');
        $this->assertDatabaseCount('derivaciones', 0);
        $r = $a->procesar($r['estado'], 'qwertxyz');
        $this->assertDatabaseHas('derivaciones', ['conversacion' => $r['estado']['conversacion'], 'motivo' => 'no_entiendo']);
        $this->assertDatabaseCount('derivaciones', 1);
    }

    public function test_cp06_atender_finalizar_y_verificar_duracion_y_responsable(): void
    {
        $this->conversar('Quiero hablar con el personal');
        $d = Derivacion::firstOrFail();
        $personal = $this->personal('admision');
        $inicio = now()->startOfSecond();
        $this->travelTo($inicio);
        $this->actingAs($personal)->from('/derivaciones')->post("/derivaciones/{$d->id}/iniciar")->assertRedirect('/derivaciones');
        $d->refresh();
        $this->assertSame($personal->id, (int) $d->atendida_por);
        $this->assertSame($inicio->getTimestamp(), $d->inicio_atencion_at->getTimestamp());
        $this->assertNull($d->fin_atencion_at);
        $this->travelTo($inicio->copy()->addSeconds(42));
        $this->post("/derivaciones/{$d->id}/finalizar")->assertRedirect('/derivaciones');
        $d->refresh();
        $this->assertNotNull($d->fin_atencion_at);
        $this->assertSame($inicio->getTimestamp() + 42, $d->fin_atencion_at->getTimestamp());
        $this->assertSame(42, $d->fin_atencion_at->getTimestamp() - $d->inicio_atencion_at->getTimestamp());
        $this->assertSame($personal->id, (int) $d->atendida_por);
        $this->get('/derivaciones')->assertOk()->assertSee('42 s')->assertSee($personal->name);
        $this->travelBack();
    }

    public function test_cp07_exportar_citas_con_datos_del_periodo(): void
    {
        $cita = $this->reservar();
        [$header, $rows] = $this->csv('citas');
        $this->assertContains('codigo', $header);
        $this->assertContains('periodo', $header);
        $this->assertCount(1, $rows);
        $this->assertSame($cita->codigo, $rows[0]['codigo']);
        $this->assertSame('web', $rows[0]['canal']);
        $this->assertSame('O2', $rows[0]['periodo']);
        $this->assertSame('programada', $rows[0]['estado']);
    }

    public function test_cp08_exportar_tramites_con_duracion(): void
    {
        $cita = $this->reservar();
        [, $rows] = $this->csv('tramites');
        $this->assertCount(1, $rows);
        $this->assertSame('obtencion', $rows[0]['tipo']);
        $this->assertSame((string) $cita->id, $rows[0]['cita_id']);
        $this->assertSame('web', $rows[0]['canal']);
        $this->assertGreaterThanOrEqual(29, (int) $rows[0]['duracion_seg']);
    }

    public function test_cp09_exportar_mensajes_con_intencion_y_tiempo(): void
    {
        $r = $this->conversar('quiero sacar una cita de odontología');
        [, $rows] = $this->csv('mensajes');
        $this->assertCount(1, $rows);
        $this->assertSame($r['estado']['conversacion'], $rows[0]['conversacion']);
        $this->assertSame('solicitar', $rows[0]['intencion_identificada']);
        $this->assertNotSame('', $rows[0]['recibido']);
        $this->assertNotSame('', $rows[0]['respondido']);
        $this->assertIsNumeric($rows[0]['respuesta_ms']);
        $this->assertGreaterThanOrEqual(0, (int) $rows[0]['respuesta_ms']);
    }

    public function test_cp10_exportar_derivaciones_con_duracion_real_calculada(): void
    {
        $this->conversar('Quiero hablar con el personal');
        $d = Derivacion::firstOrFail();
        $inicio = now()->subSeconds(35)->startOfSecond();
        $d->update(['inicio_atencion_at' => $inicio, 'fin_atencion_at' => $inicio->copy()->addSeconds(35), 'atendida_por' => $this->personal('admision')->id]);
        [, $rows] = $this->csv('derivaciones');
        $this->assertCount(1, $rows);
        $this->assertSame('humano', $rows[0]['motivo']);
        $this->assertSame((string) $d->atendida_por, $rows[0]['atendida_por']);
        $this->assertSame('35', $rows[0]['segundos_atencion']);
    }

    public function test_cp11_csv_no_expone_datos_de_identificacion_en_flujo_guiado(): void
    {
        $this->reservar();
        $this->consentimiento('00000004');
        $this->conversar('Contacto 999888777 prueba@example.test CIT-AB12CD34');
        [$header, , $citas] = $this->csv('citas');
        foreach (['dni', 'nombres', 'telefono', 'correo'] as $campo) {
            $this->assertNotContains($campo, $header);
        }
        foreach (['12345678', 'Paciente Prueba', '999999999'] as $dato) {
            // Revisar el contenido del CSV de citas, no el hash ni los logs del sistema.
            $this->assertStringNotContainsString($dato, $citas);
        }
        [, , $mensajes] = $this->csv('mensajes');
        foreach (['00000004', 'Persona Ficticia', '999888777', 'prueba@example.test', 'CIT-AB12CD34'] as $dato) {
            $this->assertStringNotContainsString($dato, $mensajes);
        }
        $this->assertStringContainsString('[DNI]', $mensajes);
        $this->assertStringContainsString('[NOMBRE]', $mensajes);
    }

    public function test_cp12_exportaciones_solo_para_jefatura(): void
    {
        foreach (['citas', 'tramites', 'mensajes', 'derivaciones'] as $tipo) {
            $this->get($this->rutaCsv($tipo))->assertRedirect(route('login'));
        }
        $this->actingAs($this->personal('admision'));
        foreach (['citas', 'tramites', 'mensajes', 'derivaciones'] as $tipo) {
            $this->get($this->rutaCsv($tipo))->assertForbidden();
        }
        $this->actingAs($this->personal('jefatura'));
        foreach (['citas', 'tramites', 'mensajes', 'derivaciones'] as $tipo) {
            $this->get($this->rutaCsv($tipo))->assertOk();
        }
    }

    public function test_cp13_bitacora_conserva_conversacion_y_periodo(): void
    {
        $r = $this->conversar('quiero sacar una cita de odontología', '00000005', 'Persona Ficticia');
        $mensajes = Mensaje::where('conversacion', $r['estado']['conversacion'])->orderBy('id')->get();
        $this->assertCount(3, $mensajes);
        foreach ($mensajes as $m) {
            $this->assertSame('O2', $m->periodo);
            $this->assertNotNull($m->recibido_at);
            $this->assertNotNull($m->respondido_at);
            $this->assertGreaterThanOrEqual(0, (int) $m->respuesta_ms);
        }
    }

    public function test_cp14_exportacion_excluye_fechas_fuera_del_rango(): void
    {
        $cita = $this->reservar();
        $response = $this->actingAs($this->personal('jefatura'))->get('/reportes/exportar/citas?'.http_build_query([
            'desde' => now()->subDays(5)->toDateString(),
            'hasta' => now()->subDays(3)->toDateString(),
        ]));
        $response->assertOk();
        $contenido = $response->streamedContent();
        $this->assertStringContainsString('codigo', $contenido);
        $this->assertStringNotContainsString($cita->codigo, $contenido);
    }
}
