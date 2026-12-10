<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    protected $table = 'mensajes';
    protected $fillable = ['conversacion', 'origen', 'paso_previo', 'mensaje', 'intencion_identificada',
        'intencion_activa', 'recibido_at', 'respondido_at', 'respuesta_ms', 'periodo', 'asistido_ia'];
    protected $casts = ['asistido_ia' => 'boolean', 'recibido_at' => 'datetime', 'respondido_at' => 'datetime'];
}