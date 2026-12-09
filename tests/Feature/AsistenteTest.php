<?php

namespace Tests\Feature;

use App\Models\{Cupo, Paciente, Profesional};
use App\Services\{AsistenteService, CitaService};
use Database\Seeders\DatosInicialesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Tramite;
class AsistenteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatosInicialesSeeder::class);
        Cupo::query()->delete(); // los cupos del seeder se cruzaban con los de cada prueba
    }

    private function cupo(string $servicio, int $dias, string $hora): Cupo
    {
        $prof = Profesional::whereHas('especialidad', fn ($q) => $q->where('nombre', $servicio))->first();
        return Cupo::create(['profesional_id' => $prof->id, 'fecha' => now()->addDays($dias)->toDateString(),
            'hora' => $hora, 'estado' => 'libre']);
    }

    public function test_reserva_en_lenguaje_natural_pasa_por_el_servicio(): void
    {
        $c = $this->cupo('Odontología', 1, '09:00:00');
        $a = app(AsistenteService::class);

        $r = $a->procesar([], 'quiero sacar una cita de odontología', 'texto');
        $this->assertSame('dni', $r['estado']['paso']);
        $r = $a->procesar($r['estado'], '12345678', 'texto');
        $this->assertSame('cupo', $r['estado']['paso']);
        $r = $a->procesar($r['estado'], '1', 'boton');
        $this->assertSame('confirmar', $r['estado']['paso']);
        $r = $a->procesar($r['estado'], 'sí', 'texto');

        $this->assertStringContainsString('CIT-', $r['respuesta']);
        $this->assertDatabaseHas('citas', ['canal' => 'web', 'estado' => 'programada']);
        $this->assertSame('ocupado', $c->fresh()->estado);
    }

    public function test_reprogramar_libera_el_cupo_anterior(): void
    {
        $c1 = $this->cupo('Odontología', 1, '09:00:00');
        $c2 = $this->cupo('Odontología', 2, '10:00:00');
        $svc = app(CitaService::class);
        $cita = $svc->reservar(Paciente::where('dni', '12345678')->first(), $c1->id, null, 'presencial');

        $svc->reprogramar($cita, $c2->id);

        $this->assertSame('libre', $c1->fresh()->estado);
        $this->assertSame('ocupado', $c2->fresh()->estado);
        $this->assertSame($c2->id, $cita->fresh()->cupo_id);
        $this->assertDatabaseHas('cita_estados', ['cita_id' => $cita->id, 'estado' => 'reprogramada']);
    }

    public function test_mensaje_clinico_no_recibe_orientacion(): void
    {
        $r = app(AsistenteService::class)->procesar([], 'tengo fiebre, qué medicamento tomo', 'texto');
        $this->assertStringContainsString('síntomas', $r['respuesta']);
        $this->assertArrayNotHasKey('intencion', $r['estado']);
    }

    public function test_reservar_y_cancelar_registran_tramites_con_periodo(): void
    {
        config(['medicion.periodo' => 'O1']);
        $c = $this->cupo('Odontología', 1, '09:00:00');
        $svc = app(CitaService::class);

        $cita = $svc->reservar(Paciente::where('dni', '12345678')->first(), $c->id, null, 'web', now()->subSeconds(30));
        $svc->cancelar($cita, now()->subSeconds(10), 'web');

        $this->assertDatabaseHas('tramites', ['tipo' => 'obtencion', 'canal' => 'web', 'periodo' => 'O1']);
        $this->assertDatabaseHas('tramites', ['tipo' => 'cancelacion', 'canal' => 'web']);
        $this->assertGreaterThanOrEqual(29, Tramite::where('tipo', 'obtencion')->first()->duracion_seg);
    }
    public function test_canal_invalido_se_rechaza(): void
    {
        $c = $this->cupo('Odontología', 1, '09:00:00');
        $this->expectException(\InvalidArgumentException::class);
        app(CitaService::class)->reservar(Paciente::where('dni', '12345678')->first(), $c->id, null, 'canal_inexistente');
    }
}