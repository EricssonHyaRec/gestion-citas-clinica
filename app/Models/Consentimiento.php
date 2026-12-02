<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consentimiento extends Model
{
    protected $table = 'consentimientos';
    protected $fillable = ['paciente_id', 'canal', 'version', 'aceptado_at'];
    protected $casts = ['aceptado_at' => 'datetime'];
}