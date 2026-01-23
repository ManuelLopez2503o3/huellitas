<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Mostrar el formulario de registro
    public function create()
    {
        return view('auth.register'); // register.blade.php
    }

    // Procesar el registro de un nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'numero_tel' => 'required|string|max:20',
            'correo' => 'required|email|max:255|unique:usuarios,correo',
            'contrasena' => 'required|string|min:8|confirmed',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagenData = null;
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $imagenData = base64_encode(file_get_contents($imagen->getRealPath()));
        }

        Usuario::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'numero_tel' => $request->numero_tel,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena),
            'imagen' => $imagenData,
        ]);

        return redirect()->route('login')->with('success', 'Registro exitoso. ¡Ahora puedes iniciar sesión!');
    }

    // -------------------- EDITAR USUARIO --------------------
    // Mostrar el formulario de edición
    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);
        return view('usuario.edit', compact('usuario')); // resources/views/usuario/edit.blade.php
    }

   

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
    
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:usuarios,correo,' . $usuario->id_usuario . ',id_usuario',
            'numero_tel' => 'nullable|string|max:20',
            'contrasena' => 'nullable|string|min:8|confirmed',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        $usuario->nombre = $request->nombre;
        $usuario->apellidos = $request->apellidos;
        $usuario->correo = $request->correo;
        $usuario->numero_tel = $request->numero_tel;
       
    
        if ($request->filled('contrasena')) {
            $usuario->contrasena = Hash::make($request->contrasena);
        }
    
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $usuario->imagen = base64_encode(file_get_contents($imagen->getRealPath()));
        }
    
        $usuario->save();
    
        return redirect()->back()->with('success', 'Perfil actualizado correctamente.');
    }
}