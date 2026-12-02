<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $table = 'bitacora';
    protected $fillable = ['user_id', 'operacion', 'resultado', 'codigo_http', 'tiempo_ms', 'periodo'];
}
