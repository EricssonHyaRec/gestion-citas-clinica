<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    // Instrumento 1 (fuente: sistema): un trámite = obtener, cancelar o reprogramar una cita
    Schema::create('tramites', function (Blueprint $t) {
        $t->id();
        $t->string('tipo');                       // obtencion | cancelacion | reprogramacion
        $t->string('canal');                      // presencial | telefonico | web
        $t->foreignId('cita_id')->nullable()->constrained('citas')->nullOnDelete();
        $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $t->timestamp('inicio_at');
        $t->timestamp('termino_at');
        $t->unsignedInteger('duracion_seg');
        $t->string('periodo', 10)->nullable();    // O1 | O2
        $t->timestamps();
        $t->index(['tipo', 'canal', 'periodo']);
    });

    // RM-02: bitácora de conversaciones (Instrumento 3, parte C)
    Schema::create('mensajes', function (Blueprint $t) {
        $t->id();
        $t->string('conversacion', 32)->index();
        $t->string('origen', 10);                 // texto | boton | auto
        $t->string('paso_previo', 20)->nullable();
        $t->text('mensaje');                      // sin datos de identificación
        $t->string('intencion_identificada', 20)->nullable();
        $t->string('intencion_activa', 20)->nullable();
        $t->timestamp('recibido_at', 3);
        $t->timestamp('respondido_at', 3)->nullable();
        $t->unsignedInteger('respuesta_ms')->nullable();
        $t->string('periodo', 10)->nullable();
        $t->timestamps();
    });

    // RF-15: derivación al personal; su duración alimenta "tiempo del personal por solicitud"
    Schema::create('derivaciones', function (Blueprint $t) {
        $t->id();
        $t->string('conversacion', 32)->nullable();
        $t->string('motivo', 20);                 // humano | no_entiendo
        $t->foreignId('atendida_por')->nullable()->constrained('users')->nullOnDelete();
        $t->timestamp('solicitada_at');
        $t->timestamp('inicio_atencion_at')->nullable();
        $t->timestamp('fin_atencion_at')->nullable();
        $t->string('periodo', 10)->nullable();
        $t->timestamps();
    });

    // RF-22: consentimiento para el tratamiento de datos personales (Ley N.° 29733)
    Schema::create('consentimientos', function (Blueprint $t) {
        $t->id();
        $t->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
        $t->string('canal', 12);
        $t->string('version', 10);
        $t->timestamp('aceptado_at');
        $t->timestamps();
    });

    // RM-06: etiqueta de periodo también en citas y bitácora
    Schema::table('citas', fn (Blueprint $t) => $t->string('periodo', 10)->nullable()->after('canal'));
    Schema::table('bitacora', fn (Blueprint $t) => $t->string('periodo', 10)->nullable()->after('tiempo_ms'));
    }

    public function down(): void
    {
        Schema::table('bitacora', fn (Blueprint $t) => $t->dropColumn('periodo'));
        Schema::table('citas', fn (Blueprint $t) => $t->dropColumn('periodo'));
        Schema::dropIfExists('consentimientos');
        Schema::dropIfExists('derivaciones');
        Schema::dropIfExists('mensajes');
        Schema::dropIfExists('tramites');
    }
};
