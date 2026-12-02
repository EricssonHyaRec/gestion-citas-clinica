<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tramite extends Model
{
    protected $fillable = ['tipo', 'canal', 'cita_id', 'user_id', 'inicio_at', 'termino_at', 'duracion_seg', 'periodo'];
    protected $casts = ['inicio_at' => 'datetime', 'termino_at' => 'datetime'];

    public function cita() { return $this->belongsTo(Cita::class); }
}