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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();                  // código único (RN-05)
            $table->foreignId('paciente_id')->constrained('pacientes');
            $table->foreignId('cupo_id')->constrained('cupos');
            $table->string('estado')->default('programada');     // programada, confirmada, atendida, ausente, cancelada
            $table->string('canal')->default('app');             // app o consola
            $table->foreignId('registrada_por')->nullable()->constrained('users');
            $table->timestamp('inicio_registro_at')->nullable(); // inicio de la programación (RM-01)
            $table->timestamp('emision_at')->nullable();         // emisión del comprobante (RM-01)
            $table->timestamp('llegada_at')->nullable();         // llegada del paciente (RM-02)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
