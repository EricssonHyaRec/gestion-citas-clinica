<?php

namespace Tests\Feature;

use App\Models\Mensaje;
use App\Services\AsistenteService;
use Database\Seeders\DatosInicialesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Gemini solo interpreta; las acciones y las reglas clínicas siguen en el código. */
class GeminiTest extends TestCase
{
    use RefreshDatabase;

    private const NO_ENTENDIDO = 'ayer perdí mi comprobante, ¿qué hago?';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatosInicialesSeeder::class);
        Http::preventStrayRequests();
    }

    private function conGemini(array $json, int $status = 200): void
    {
        config(['services.gemini.key' => 'clave-de-prueba']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(
            $status === 200 ? ['candidates' => [['content' => ['parts' => [['text' => json_encode($json)]]]]]] : ['error' => 'x'],
            $status
        )]);
    }

    public function test_sin_clave_funciona_solo_con_reglas_y_no_llama_a_internet(): void
    {
        $r = app(AsistenteService::class)->procesar([], self::NO_ENTENDIDO);

        $this->assertStringContainsString('No logr', $r['respuesta']);
        Http::assertNothingSent();
        $this->assertFalse(Mensaje::first()->asistido_ia);
    }

    public function test_gemini_responde_una_pregunta_administrativa(): void
    {
        $this->conGemini(['intencion' => 'informacion', 'respuesta' => 'Puede acudir a admisión con su DNI.']);

        $r = app(AsistenteService::class)->procesar([], self::NO_ENTENDIDO);

        $this->assertStringContainsString('acudir a admisión', $r['respuesta']);
        $this->assertTrue(Mensaje::first()->asistido_ia);
    }

    public function test_gemini_puede_iniciar_un_tramite_pero_la_accion_la_hace_el_codigo(): void
    {
        $this->conGemini(['intencion' => 'cancelar', 'respuesta' => '']);

        $r = app(AsistenteService::class)->procesar([], 'me arrepentí de venir mañana');

        $this->assertSame('cancelar', $r['estado']['intencion']);
        $this->assertSame('dni', $r['estado']['paso']); // el flujo normal pide el DNI
        $this->assertDatabaseCount('citas', 0);
    }

    public function test_si_gemini_responde_algo_clinico_se_descarta(): void
    {
        $this->conGemini(['intencion' => 'otra', 'respuesta' => 'Para la fiebre tome abundante agua y descanse.']);

        $r = app(AsistenteService::class)->procesar([], self::NO_ENTENDIDO);

        $this->assertStringNotContainsString('fiebre', $r['respuesta']);
        $this->assertStringContainsString('No logr', $r['respuesta']);
    }

    public function test_si_gemini_falla_se_usa_el_asistente_por_reglas(): void
    {
        $this->conGemini([], 500);

        $r = app(AsistenteService::class)->procesar([], self::NO_ENTENDIDO);

        $this->assertStringContainsString('No logr', $r['respuesta']);
        $this->assertFalse(Mensaje::first()->asistido_ia);
    }

    public function test_a_gemini_no_se_le_envian_datos_personales(): void
    {
        $this->conGemini(['intencion' => 'otra', 'respuesta' => 'Consulte en admisión.']);

        app(AsistenteService::class)->procesar([], 'perdí el comprobante del DNI 12345678 y el correo ana@mail.com');

        Http::assertSent(function ($req) {
            $cuerpo = json_encode($req->data());
            return str_contains($cuerpo, '[DNI]') && !str_contains($cuerpo, '12345678') && !str_contains($cuerpo, 'ana@mail.com');
        });
    }
}
