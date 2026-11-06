<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cupo extends Model
{
    protected $fillable = ['profesional_id', 'fecha', 'hora', 'estado'];

    public function profesional() { return $this->belongsTo(Profesional::class); }
    public function citas() { return $this->hasMany(Cita::class); }

}
