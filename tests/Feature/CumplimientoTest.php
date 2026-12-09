<?php

namespace Tests\Feature;

use App\Models\{Cupo, Paciente, Profesional, User};
use App\Services\AsistenteService;
use Database\Seeders\DatosInicialesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** RF-22 consentimiento · RM-02 bitácora de conversaciones · RF-15 derivaciones · exportación CSV · reportes. */
class CumplimientoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatosInicialesSeeder::class);
    }

    private function iniciarSolicitudNueva(AsistenteService $a): array
    {
        $r = $a->procesar([], 'quiero sacar una cita de odontología', 'texto');
        $r = $a->procesar($r['estado'], '87654321', 'texto');
        $this->assertSame('nombre', $r['estado']['paso']);
        $r = $a->procesar($r['estado'], 'Maria Quispe Rojas', 'texto');
        $this->assertSame('consentimiento', $r['estado']['paso']);

        return $r;
    }

    public function test_paciente_nuevo_debe_aceptar_el_consentimiento_antes_de_guardarse(): void
    {
        $a = app(AsistenteService::class);
        $r = $this->iniciarSolicitudNueva($a);

        // Todavía no se guardó ningún dato personal
        $this->assertDatabaseMissing('pacientes', ['dni' => '87654321']);

        $r = $a->procesar($r['estado'], 'Sí, acepto', 'boton');

        $paciente = Paciente::where('dni', '87654321')->first();
        $this->assertNotNull($paciente);
        $this->assertSame(1, $paciente->consentimientos()->count());
        $this->assertSame('web', $paciente->consentimientos()->first()->canal);
        $this->assertSame('cupo', $r['estado']['paso']);
    }

    public function test_si_rechaza_el_consentimiento_no_se_guarda_nada(): void
    {
        $a = app(AsistenteService::class);
        $r = $this->iniciarSolicitudNueva($a);

        $r = $a->procesar($r['estado'], 'No acepto', 'boton');

        $this->assertDatabaseMissing('pacientes', ['dni' => '87654321']);
        $this->assertDatabaseCount('consentimientos', 1); // solo el del paciente de prueba
        $this->assertArrayNotHasKey('nombre', $r['estado']);
    }

    public function test_las_conversaciones_se_registran_sin_datos_de_identificacion(): void
    {
        $a = app(AsistenteService::class);
        $r = $a->procesar([], 'quiero sacar una cita de odontología', 'texto');
        $a->procesar($r['estado'], '12345678', 'texto');

        $this->assertDatabaseCount('mensajes', 2);
        $this->assertDatabaseHas('mensajes', ['mensaje' => '[DNI]', 'paso_previo' => 'dni', 'origen' => 'texto']);
        $this->assertDatabaseMissing('mensajes', ['mensaje' => '12345678']);
        $this->assertSame(1, \App\Models\Mensaje::distinct('conversacion')->count('conversacion'));
        $this->assertNotNull(\App\Models\Mensaje::first()->respuesta_ms);
    }

    public function test_pedir_hablar_con_el_personal_registra_una_derivacion(): void
    {
        app(AsistenteService::class)->procesar([], 'quiero hablar con una persona', 'texto');

        $this->assertDatabaseHas('derivaciones', ['motivo' => 'humano']);
    }

    public function test_el_personal_puede_atender_una_derivacion(): void
    {
        app(AsistenteService::class)->procesar([], 'quiero hablar con una persona', 'texto');
        $admision = User::where('rol', 'admision')->first();
        $id = \App\Models\Derivacion::first()->id;

        $this->actingAs($admision)->get('/derivaciones')->assertOk();
        $this->actingAs($admision)->post("/derivaciones/$id/iniciar")->assertRedirect();
        $this->actingAs($admision)->post("/derivaciones/$id/finalizar")->assertRedirect();

        $d = \App\Models\Derivacion::first();
        $this->assertNotNull($d->inicio_atencion_at);
        $this->assertNotNull($d->fin_atencion_at);
        $this->assertSame($admision->id, $d->atendida_por);
    }

    public function test_jefatura_exporta_csv_y_admision_no(): void
    {
        $jefe = User::where('rol', 'jefatura')->first();
        $url = '/reportes/exportar/citas?desde=2020-01-01&hasta=2099-12-31';

        $csv = $this->actingAs($jefe)->get($url);
        $csv->assertOk();
        $this->assertStringContainsString('codigo,fecha,hora,servicio,canal,estado', $csv->streamedContent());

        $this->actingAs(User::where('rol', 'admision')->first())->get($url)->assertForbidden();
        $this->actingAs($jefe)->get('/reportes/exportar/usuarios')->assertNotFound();
    }

    public function test_reportes_carga_con_los_nuevos_indicadores(): void
    {
        $jefe = User::where('rol', 'jefatura')->first();
        app(AsistenteService::class)->procesar([], 'hola', 'auto');

        $this->actingAs($jefe)->get('/reportes')->assertOk()->assertSee('Asistente conversacional');
    }
}
