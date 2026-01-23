<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo' => ['required', 'email'],
            'contrasena' => ['required'],
        ]);

        // Buscar usuario por correo
        $user = Usuario::where('correo', $credentials['correo'])->first();

        // Verificar si existe y si la contraseña es correcta
        if ($user && Hash::check($credentials['contrasena'], $user->contrasena)) {
            Auth::guard('usuario')->login($user);
            $request->session()->regenerate();

            // 🔥 Redirección según el rol
            if ($user->rol === 'admin') {
                return redirect()->route('dashboard')->with('success', 'Bienvenido administrador');
            } else {
                return redirect()->route('home')->with('success', 'Bienvenido usuario');
            }
        }

        // Si las credenciales no son correctas
        return back()->withErrors([
            'correo' => 'Correo o contraseña incorrectos',
        ])->withInput();
    }
    public function dashboard()
    {
        if (auth('usuario')->check()) {
            $usuario = auth('usuario')->user();
    
            // 🔥 Trae las mascotas con el nombre del usuario que las publicó
            $mascotas = \App\Models\Mascota::with('usuario')->get();
    
            return view('dashboard.dashboard', compact('usuario', 'mascotas'));
        }
    
        return redirect()->route('login');
    }
    public function logout(Request $request)
    {
        Auth::guard('usuario')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}