<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function form()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credenciales)) {
            if (!in_array(Auth::user()->rol, ['admision', 'jefatura'])) {
                Auth::logout();
                return back()->withErrors(['email' => 'No tienes acceso al panel']);
            }
            $request->session()->regenerate();
            return redirect('/cupos');
        }

        return back()->withErrors(['email' => 'Credenciales incorrectas'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}