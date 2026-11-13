<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitaEstado extends Model
{
    protected $fillable = ['cita_id', 'estado', 'detalle'];

    public function cita() { return $this->belongsTo(Cita::class); }
}
