<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = ['dni', 'nombres', 'telefono', 'correo', 'user_id'];

    public function user() { return $this->belongsTo(User::class); }
    public function citas() { return $this->hasMany(Cita::class); }
    public function consentimientos() { return $this->hasMany(Consentimiento::class); }

    /** RF-22: ¿el paciente ya aceptó el tratamiento de sus datos personales? */
    public function tieneConsentimiento(): bool
    {
        return $this->consentimientos()->exists();
    }

    /** RF-22: deja constancia de la aceptación (Ley N.° 29733). */
    public function registrarConsentimiento(string $canal): Consentimiento
    {
        return $this->consentimientos()->create([
            'canal' => $canal,
            'version' => config('asistente.consentimiento_version'),
            'aceptado_at' => now(),
        ]);
    }
}
