<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RM-04: índices para bajar el tiempo de respuesta del panel y del asistente
 * (búsqueda de cupos libres, citas por paciente y reportes por período).
 */
return new class extends Migration
{
    private array $indices = [
        'cupos'         => [['estado', 'fecha', 'hora']], // ya existe unique(profesional_id, fecha, hora)
        'citas'         => [['paciente_id', 'estado'], ['cupo_id'], ['canal', 'periodo']],
        'cita_estados'  => [['cita_id']],
        'bitacora'      => [['created_at']],
        'mensajes'      => [['recibido_at']],
        'derivaciones'  => [['solicitada_at']],
        'tramites'      => [['inicio_at']],
    ];

    public function up(): void
    {
        foreach ($this->indices as $tabla => $lista) {
            Schema::table($tabla, function (Blueprint $t) use ($lista) {
                foreach ($lista as $columnas) {
                    $t->index($columnas);
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->indices as $tabla => $lista) {
            Schema::table($tabla, function (Blueprint $t) use ($lista) {
                foreach ($lista as $columnas) {
                    $t->dropIndex($columnas);
                }
            });
        }
    }
};
