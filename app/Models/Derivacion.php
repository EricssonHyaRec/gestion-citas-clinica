<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Derivacion extends Model
{
    protected $table = 'derivaciones';
    protected $fillable = ['conversacion', 'motivo', 'atendida_por', 'solicitada_at', 'inicio_atencion_at', 'fin_atencion_at', 'periodo'];
    protected $casts = [
        'solicitada_at' => 'datetime', 'inicio_atencion_at' => 'datetime', 'fin_atencion_at' => 'datetime',
    ];

    public function atendidaPor() { return $this->belongsTo(User::class, 'atendida_por'); }
}