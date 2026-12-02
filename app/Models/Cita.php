<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    public const CANALES = ['presencial', 'telefonico', 'web'];

    protected $attributes = ['canal' => 'web'];
    
    protected $fillable = ['codigo', 'paciente_id', 'cupo_id', 'estado', 'canal',
        'registrada_por', 'inicio_registro_at', 'emision_at', 'llegada_at', 'periodo'];

    protected $casts = [
        'inicio_registro_at' => 'datetime',
        'emision_at' => 'datetime',
        'llegada_at' => 'datetime',
    ];

    public function paciente() { return $this->belongsTo(Paciente::class); }
    public function cupo() { return $this->belongsTo(Cupo::class); }
    public function estados() { return $this->hasMany(CitaEstado::class); }

}
