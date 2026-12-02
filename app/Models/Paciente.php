<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = ['dni', 'nombres', 'telefono', 'correo', 'user_id'];

    public function user() { return $this->belongsTo(User::class); }
    public function citas() { return $this->hasMany(Cita::class); }
    public function consentimientos() { return $this->hasMany(Consentimiento::class); }
}
