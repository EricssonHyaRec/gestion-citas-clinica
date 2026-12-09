<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $datos['email'])->first();

        if (!$user || !Hash::check($datos['password'], $user->password)) {
            return response()->json(['mensaje' => 'Credenciales incorrectas'], 401);
        }

        $token = $user->createToken('app-android')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user->only('id', 'name', 'email', 'rol'),
        ]);
    }

    public function registro(Request $request)
    {
        $d = $request->validate([
            'dni' => 'required|digits:8',
            'nombres' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:15',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'consentimiento' => 'accepted', // RF-22: el usuario debe aceptar el tratamiento de sus datos
        ]);

        $paciente = Paciente::where('dni', $d['dni'])->first();
        if ($paciente && $paciente->user_id) {
            return response()->json(['message' => 'Ya existe una cuenta con ese DNI'], 409);
        }

        $user = DB::transaction(function () use ($d, $paciente) {
            $user = User::create([
                'name' => $d['nombres'],
                'email' => $d['email'],
                'password' => Hash::make($d['password']),
                'rol' => 'paciente',
            ]);

            if ($paciente) {
                $paciente->update([
                    'user_id' => $user->id,
                    'correo' => $d['email'],
                    'telefono' => $d['telefono'] ?? $paciente->telefono,
                ]);
            } else {
                Paciente::create([
                    'dni' => $d['dni'],
                    'nombres' => $d['nombres'],
                    'telefono' => $d['telefono'] ?? null,
                    'correo' => $d['email'],
                    'user_id' => $user->id,
                ]);
            }

            $paciente = $paciente ?? Paciente::where('user_id', $user->id)->first();
            $paciente->registrarConsentimiento('web');

            return $user;
        });

        return response()->json([
            'token' => $user->createToken('app-android')->plainTextToken,
            'user' => $user->only('id', 'name', 'email', 'rol'),
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['mensaje' => 'Sesión cerrada']);
    }
}