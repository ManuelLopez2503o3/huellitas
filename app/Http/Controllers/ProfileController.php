<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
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
        // Solo seleccionamos los campos necesarios
        $user = Usuario::select('id_usuario','nombre','apellidos','correo','numero_tel')->find($request->user()->id_usuario);

        return view('profile.edit', ['user' => $user]);
    }

    /**
     * Actualizar información del perfil
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($request->hasFile('imagen')) {
            $imagen = file_get_contents($request->file('imagen')->getRealPath());
            $extension = $request->file('imagen')->extension();
            $user->imagen = 'data:image/' . $extension . ';base64,' . base64_encode($imagen);
        }

        if ($user->isDirty('correo')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Eliminar cuenta
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Ver perfil de otro usuario
     */
    public function verPerfil($usuarioId)
    {
        // Solo traer campos necesarios para la vista
        $usuario = Usuario::select('id_usuario', 'nombre', 'apellidos', 'correo')
                    ->findOrFail($usuarioId);

        // Traer perros del usuario, solo campos esenciales
        $perros = Perro::where('user_id', $usuarioId)
                    ->select('id','nombre','tamano','direccion','estatus','imagen')
                    ->get();

        return view('perfil', compact('usuario', 'perros'));
    }
}