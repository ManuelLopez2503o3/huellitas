<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisteredUserController extends Controller
{
    // Mostrar formulario de registro
    public function create()
    {
        return view('register');  // Mostramos la vista sin 'auth.' ya que no usamos Laravel Auth
    }

    // Guardar datos del nuevo usuario
    public function store(Request $request)
    {
        // Validación del formulario
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',  // Confirmación de contraseña
        ]);

        // Crear el usuario
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password); // Hasheamos la contraseña
        $user->save();  // Guardamos el nuevo usuario

        // Redirigir al login después del registro
        return redirect()->route('login')->with('success', 'Registro exitoso. ¡Ahora puedes iniciar sesión!');
    }
}
