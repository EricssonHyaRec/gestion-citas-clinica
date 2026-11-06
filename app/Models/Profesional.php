<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    protected $table = 'profesionales';
    protected $fillable = ['nombres', 'especialidad_id'];


    public function especialidad() { return $this->belongsTo(Especialidad::class); }
    public function cupos() { return $this->hasMany(Cupo::class); }

}
