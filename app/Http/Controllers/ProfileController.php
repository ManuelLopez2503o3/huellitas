<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\Usuario;
use App\Models\Perro;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Mostrar el formulario de edición del perfil del usuario logueado
     */
    public function edit(Request $request): View
    {
        $usuario = Auth::guard('usuario')->user();

        $perros = Perro::where('user_id', $usuario->id_usuario)
            ->with('adopciones')
            ->get();

        return view('perfil', compact('usuario', 'perros'));
    }

    /**
     * Actualizar información del perfil
     */
    public function update(Request $request): RedirectResponse
    {
        $usuario = Auth::guard('usuario')->user();

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', 'unique:usuarios,correo,' . $usuario->id_usuario . ',id_usuario'],
            'numero_tel' => ['nullable', 'string', 'max:20'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $usuario->nombre = $request->nombre;
        $usuario->apellidos = $request->apellidos;
        $usuario->correo = $request->correo;
        $usuario->numero_tel = $request->numero_tel;

        if ($request->hasFile('imagen')) {
            $imagen = file_get_contents($request->file('imagen')->getRealPath());
            $extension = $request->file('imagen')->extension();
            $usuario->imagen = 'data:image/' . $extension . ';base64,' . base64_encode($imagen);
        }

        $usuario->save();

        return Redirect::back()->with('status', 'profile-updated');
    }

    /**
     * Eliminar cuenta
     */
    public function destroy(Request $request): RedirectResponse
    {
        $usuario = Auth::guard('usuario')->user();

        Auth::guard('usuario')->logout();

        $usuario->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Ver perfil de otro usuario
     */
    public function verPerfil($usuarioId)
    {
        $usuario = Usuario::select('id_usuario', 'nombre', 'apellidos', 'correo', 'numero_tel', 'imagen')
            ->findOrFail($usuarioId);

        $perros = Perro::where('user_id', $usuarioId)
            ->with('adopciones')
            ->get();

        return view('perfil', compact('usuario', 'perros'));
    }
}