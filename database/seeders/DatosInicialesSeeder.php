<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{User, Especialidad, Profesional, Paciente, Cupo};
use Illuminate\Support\Facades\Hash;

class DatosInicialesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuarios por rol
        User::create(['name'=>'Admisión','email'=>'admision@citas.test','password'=>Hash::make('12345678'),'rol'=>'admision']);
        User::create(['name'=>'Jefatura','email'=>'jefatura@citas.test','password'=>Hash::make('12345678'),'rol'=>'jefatura']);
        $userPac = User::create(['name'=>'Paciente Prueba','email'=>'paciente@citas.test','password'=>Hash::make('12345678'),'rol'=>'paciente']);

        // Especialidades y profesionales
        $med = Especialidad::create(['nombre'=>'Medicina General']);
        $odo = Especialidad::create(['nombre'=>'Odontología']);
        $p1 = Profesional::create(['nombres'=>'Dr. Juan Pérez','especialidad_id'=>$med->id]);
        $p2 = Profesional::create(['nombres'=>'Dra. Ana Rojas','especialidad_id'=>$odo->id]);

        // Paciente ligado al usuario de prueba
        $pac = Paciente::create(['dni'=>'12345678','nombres'=>'Paciente Prueba','telefono'=>'999999999','user_id'=>$userPac->id]);
        $pac->registrarConsentimiento('web'); // RF-22: el paciente de prueba ya aceptó el tratamiento de datos

        // Cupos de mañana, cada 30 min de 8:00 a 10:00
        $fecha = now()->addDay()->toDateString();
        foreach ([$p1, $p2] as $p) {
            foreach (['08:00','08:30','09:00','09:30','10:00'] as $h) {
                Cupo::create(['profesional_id'=>$p->id,'fecha'=>$fecha,'hora'=>$h]);
            }
        }
    }
}
